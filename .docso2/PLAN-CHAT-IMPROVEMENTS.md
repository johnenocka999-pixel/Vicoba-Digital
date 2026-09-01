# Chat System Improvements Plan

## Overview
Three interconnected features to upgrade the VICOBA chat system:
1. **File/Photo Attachments** in group chat (and personal chat)
2. **Personal/Direct Messaging** (inbox) between individual members
3. **Group-to-Private Bridge** — click a member in group chat to start a private conversation

---

## Feature 1: File & Photo Attachments

### 1.1 Database Migration

**New migration:** `add_attachment_fields_to_chat_messages.php`

Add columns to existing `chat_messages` table:
```
attachment_path   string  nullable  (stored path like "chat-attachments/abc123.pdf")
attachment_type   string  nullable  ("image", "document")
attachment_name   string  nullable  (original filename like "receipt.pdf")
```

### 1.2 Backend — Controller Changes

**File:** `app/Http/Controllers/ChatController.php`

- Modify `store()` method:
  - Accept both JSON (`Content-Type: application/json`) and `multipart/form-data`
  - When `$request->hasFile('attachment')`:
    - Validate: `max:5120` (5MB), `mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,txt,csv`
    - Store in `storage/app/public/chat-attachments/` via `$file->store('chat-attachments', 'public')`
    - Determine type: if image mime → `"image"`, else → `"document"`
    - Save `attachment_path`, `attachment_type`, `attachment_name` on the message
  - If no attachment, require `message` text (at least one of text or attachment required)

- Modify `index()` and `fetch()`:
  - Eager-load or include `attachment_path`, `attachment_type`, `attachment_name` in JSON responses

### 1.3 Frontend — Group Chat View Changes

**File:** `resources/views/chat/index.blade.php`

**Input Bar Redesign:**
- Add a paperclip/attachment button (left of emoji button)
- Hidden `<input type="file" id="fileInput">` triggered by the button
- Accept attribute: `.jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.txt,.csv`
- Show filename + size + preview (for images) above the input bar when file selected
- "X" button to remove selected file before sending

**Drag & Drop:**
- Add dragover/drop event listeners on the chat area
- Show a full-screen overlay "Drop file here" when dragging
- On drop: select the file for upload

**Message Rendering:**
- For messages with `attachment_type === 'image'`:
  - Render `<img>` with `src="{{ asset('storage/' + msg.attachment_path) }}"` inside the message bubble
  - Click to open full-size in a lightbox overlay
- For messages with `attachment_type === 'document'`:
  - Render a file card with: file icon, filename, file size, download button
  - Link to `{{ asset('storage/' + msg.attachment_path) }}`

**Message Object Extension:**
- Add `attachment_path`, `attachment_type`, `attachment_name` to the message JS object
- Update `sendMessage()` to use `FormData` when a file is selected (not JSON)

### 1.4 File Cleanup
- When a chat message is deleted (future feature), delete the associated file from storage

---

## Feature 2: Personal/Direct Messaging (Inbox)

### 2.1 Database Migrations

**Migration 1:** `create_conversations_table.php`
```
conversations
  id              bigint PK
  user1_id        FK -> users (cascade)
  user2_id        FK -> users (cascade)
  last_message_at timestamp nullable
  created_at      timestamp
  updated_at      timestamp
  UNIQUE INDEX (user1_id, user2_id)  -- ensure one conversation per pair
```

**Migration 2:** `create_personal_messages_table.php`
```
personal_messages
  id               bigint PK
  conversation_id  FK -> conversations (cascade)
  sender_id        FK -> users (cascade)
  message          text nullable (nullable because attachment-only messages are allowed)
  attachment_path  string nullable
  attachment_type  string nullable  ("image" or "document")
  attachment_name  string nullable
  read_at          timestamp nullable
  created_at       timestamp
  updated_at       timestamp
  INDEX (conversation_id, created_at)
```

### 2.2 Models

**New Model:** `app/Models/Conversation.php`
```php
fillable: ['user1_id', 'user2_id', 'last_message_at']
casts: ['last_message_at' => 'datetime']
relationships:
  - user1() belongsTo User
  - user2() belongsTo User
  - messages() hasMany PersonalMessage
  - unreadCountFor($userId) — scope/method to count unread messages
```

**New Model:** `app/Models/PersonalMessage.php`
```php
fillable: ['conversation_id', 'sender_id', 'message', 'attachment_path', 'attachment_type', 'attachment_name', 'read_at']
casts: ['read_at' => 'datetime']
relationships:
  - conversation() belongsTo Conversation
  - sender() belongsTo User
```

### 2.3 Backend — Controller

**New Controller:** `app/Http/Controllers/PersonalChatController.php`

Methods:
| Method | HTTP | Route | Purpose |
|--------|------|-------|---------|
| `index()` | GET | `personal-chat.index` | Render inbox page with conversation list + selected chat |
| `store(Request $request)` | POST | `personal-chat.store` | Send a message (create conversation if needed) |
| `fetch(Request $request)` | GET | `personal-chat.fetch` | Poll for new messages in a conversation |
| `markAsRead(Conversation $conversation)` | POST | `personal-chat.mark-read` | Mark all messages in conversation as read |
| `unreadCount()` | GET | `personal-chat.unread-count` | Return total unread count (for navbar badge) |

**Key Logic:**
- `store()`: Accept `receiver_id`, `message`, optional `attachment` file
- If no conversation exists between the two users, create one
- Normalize `user1_id`/`user2_id` so `user1_id < user2_id` (consistent ordering)
- Send notification to receiver via `NotificationService::notifyUser()`
- Return the new message as JSON

**Policies:**
- Users can only access conversations they are part of
- Only the receiver can mark messages as read

### 2.4 Routes

**Add to `routes/web.php`:**
```php
// Personal Chat / Inbox
Route::get('/inbox', [PersonalChatController::class, 'index'])->name('personal-chat.index');
Route::post('/inbox', [PersonalChatController::class, 'store'])->name('personal-chat.store');
Route::get('/inbox/fetch', [PersonalChatController::class, 'fetch'])->name('personal-chat.fetch');
Route::post('/inbox/{conversation}/read', [PersonalChatController::class, 'markAsRead'])->name('personal-chat.mark-read');
Route::get('/inbox/unread-count', [PersonalChatController::class, 'unreadCount'])->name('personal-chat.unread-count');
```

### 2.5 Sidebar Integration

**Add to `resources/views/layouts/sidebar.blade.php`:**
- Add "Inbox" link to all role sections (member, treasurer, secretary, chairperson)
- Show unread badge using Alpine.js polling (similar to notification bell)
- Place it near the "Group Chat" link in each section

**Unread Badge:**
- Add an Alpine.js component `inboxBadge()` to the navbar or sidebar
- Poll `/inbox/unread-count` every 30 seconds (reuse notification polling pattern)
- Show red badge with count when > 0

### 2.6 View — WhatsApp-Style Inbox

**New View:** `resources/views/chat/personal.blade.php`

**Layout (h-[calc(100vh-8rem)] flex):**

**Left Panel (w-80):**
- Header: "Inbox" title + search input
- Conversation List:
  - Each item: avatar, name, last message preview (truncated), timestamp, unread count badge
  - Sorted by `last_message_at` desc
  - Highlight selected conversation
  - Empty state: "No conversations yet"
- Search: Filter conversations by member name

**Right Panel (flex-1):**
- Chat header: receiver name + avatar + back button (mobile)
- Message list: Same as group chat but simpler (no role badges, just names)
- Input bar: Same as group chat with attachment support
- Empty state when no conversation selected: "Select a conversation or start a new one"

**New Conversation:**
- "New Chat" button in the left panel header
- Shows a modal/dropdown with searchable member list
- Click a member to start/open conversation

### 2.7 Notification for New Messages

When a personal message is sent:
- Use `NotificationService::notifyUser()` to create an in-app notification
- Title: "New message from {sender_name}"
- Message: preview of the message (first 80 chars)
- Type: "info"
- Reference: the conversation

### 2.8 Translations

**Add to `lang/en/messages.php` and `lang/sw/messages.php`:**
```php
'inbox' => 'Inbox',
'inbox_subtitle' => 'Private messages with group members',
'new_chat' => 'New Chat',
'search_members' => 'Search members...',
'no_conversations' => 'No conversations yet',
'start_private_chat' => 'Start a private conversation',
'type_message_inbox' => 'Type a message...',
'new_message_from' => 'New message from :name',
'unread_messages' => ':count unread',
'drop_files_here' => 'Drop files here',
'file_too_large' => 'File is too large. Maximum size is 5MB.',
'invalid_file_type' => 'File type not allowed.',
'attachment' => 'Attachment',
'download_file' => 'Download',
'view_image' => 'View image',
'photo' => 'Photo',
'document' => 'Document',
'start_conversation_with' => 'Start conversation with :name',
```

---

## Feature 3: Group-to-Private Bridge

### 3.1 Group Chat Members Sidebar Enhancement

**File:** `resources/views/chat/index.blade.php`

In the right sidebar members list:
- Add a "Message" icon button next to each member (except the current user)
- The button links to `/inbox?user={member_user_id}`
- On hover: show tooltip "Private message"

**Implementation in the `@forelse($members as $member)` loop:**
```blade
@if($member->user_id !== auth()->id())
<a href="{{ route('personal-chat.index', ['user' => $member->user_id]) }}"
   class="text-primary-400 hover:text-accent-500 transition-colors"
   title="{{ __('messages.private_message') }}">
    <svg><!-- chat bubble icon --></svg>
</a>
@endif
```

### 3.2 Auto-Open Conversation

**File:** `app/Http/Controllers/PersonalChatController.php`

- `index()` method accepts optional `?user={userId}` query parameter
- If provided, find or create conversation with that user
- Auto-select it in the left panel
- Pre-focus the input field

**Frontend:**
- On page load, check if URL has `?user=` parameter
- If yes, auto-select that conversation and focus input

---

## Implementation Order

### Phase 1: File Attachments (Group Chat)
1. Create migration for attachment columns on `chat_messages`
2. Update `ChatController::store()` to handle file uploads
3. Update `ChatController::index()` and `fetch()` to include attachment data
4. Update group chat view: file button, drag-drop, preview, rendering
5. Test with images and documents

### Phase 2: Personal Chat
1. Create migrations for `conversations` and `personal_messages`
2. Create `Conversation` and `PersonalMessage` models
3. Create `PersonalChatController` with all methods
4. Add routes to `routes/web.php`
5. Create `personal.blade.php` view (WhatsApp-style)
6. Add sidebar links for all roles
7. Add navbar unread badge
8. Add notification on new message
9. Add translations

### Phase 3: Group-to-Private Bridge
1. Add "Message" button to group chat members sidebar
2. Add `?user=` parameter support to `PersonalChatController::index()`
3. Auto-open conversation when arriving from group chat

---

## File Summary

### New Files
| File | Purpose |
|------|---------|
| `database/migrations/xxxx_add_attachment_fields_to_chat_messages.php` | Add attachment columns |
| `database/migrations/xxxx_create_conversations_table.php` | Conversations table |
| `database/migrations/xxxx_create_personal_messages_table.php` | Personal messages table |
| `app/Models/Conversation.php` | Conversation model |
| `app/Models/PersonalMessage.php` | Personal message model |
| `app/Http/Controllers/PersonalChatController.php` | Inbox controller |
| `resources/views/chat/personal.blade.php` | Inbox view |

### Modified Files
| File | Changes |
|------|---------|
| `app/Http/Controllers/ChatController.php` | Add file upload support in `store()`, include attachments in responses |
| `resources/views/chat/index.blade.php` | File upload UI, attachment rendering, member sidebar "Message" button |
| `resources/views/layouts/sidebar.blade.php` | Add "Inbox" link to all role sections |
| `resources/views/layouts/navbar.blade.php` | Add inbox unread badge |
| `routes/web.php` | Add personal chat routes |
| `lang/en/messages.php` | Add new translation keys |
| `lang/sw/messages.php` | Add new translation keys |

---

## Security Considerations

1. **File validation**: Always validate file type and size server-side (not just client-side)
2. **Storage visibility**: Use `public` disk but with unique filenames (Laravel's `store()` handles this)
3. **Access control**: Users can only access conversations they are part of
4. **XSS prevention**: Escape all user-generated content in Blade templates (use `{{ }}` not `{!! !!}`)
5. **CSRF protection**: All POST routes use `@csrf` middleware (already configured in routes)
6. **Rate limiting**: Apply throttle middleware to message send endpoints
7. **File type spoofing**: Use Laravel's `mimes` validation (checks actual file content, not just extension)
