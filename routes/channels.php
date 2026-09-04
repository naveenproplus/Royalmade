<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\SupportChat;
use Illuminate\Support\Facades\Auth;

Broadcast::channel('support-chat.{chatId}', function ($user, $chatId) {
    // Debug: Log authentication status
    \Log::info('Broadcasting auth attempt', [
        'chatId' => $chatId,
        'user_from_param' => $user ? $user->id : null,
        'auth_check' => Auth::check(),
        'auth_user' => Auth::check() ? Auth::id() : null,
        'auth_user_type' => Auth::check() ? Auth::user()->user_type : null
    ]);
    
    // If $user is null, try to get from Auth facade
    if (!$user) {
        $user = Auth::user();
        if (!$user) {
            \Log::warning('No authenticated user for broadcast channel');
            return false;
        }
    }
    
    // Check if the user is part of this chat (either as user or admin)
    $chat = SupportChat::find($chatId);
    
    if (!$chat) {
        \Log::warning('Channel auth failed: chat not found', ['chatId' => $chatId, 'userId' => $user->id]);
        return false;
    }
    
    $isAuthorized = $chat->user_id == $user->id || $chat->admin_id == $user->id;
    
    \Log::info('Channel authorization', [
        'chatId' => $chatId,
        'userId' => $user->id,
        'userType' => $user->user_type,
        'isAuthorized' => $isAuthorized,
        'chatUserId' => $chat->user_id,
        'chatAdminId' => $chat->admin_id
    ]);
    
    return $isAuthorized;
});

Broadcast::channel('admin-support-chats', function ($user) {
    // Debug: Log authentication attempt
    \Log::info('Admin support chats channel auth attempt', [
        'user_from_param' => $user ? $user->id : null,
        'auth_check' => Auth::check(),
        'auth_user' => Auth::check() ? Auth::id() : null,
        'auth_user_type' => Auth::check() ? Auth::user()->user_type : null
    ]);
    
    // If $user is null, try to get from Auth facade
    if (!$user) {
        $user = Auth::user();
        if (!$user) {
            \Log::warning('No authenticated user for admin-support-chats channel');
            return false;
        }
    }
    
    // Only admins can listen to this channel
    $isAdmin = $user->user_type === 'admin';
    
    \Log::info('Admin support chats channel authorization', [
        'userId' => $user->id,
        'userType' => $user->user_type,
        'isAdmin' => $isAdmin
    ]);
    
    return $isAdmin;
});

Broadcast::channel('user-notifications.{userId}', function ($user, $userId) {
    // Debug: Log authentication attempt
    \Log::info('User notifications channel auth attempt', [
        'userId' => $userId,
        'user_from_param' => $user ? $user->id : null,
        'auth_check' => Auth::check(),
        'auth_user' => Auth::check() ? Auth::id() : null
    ]);
    
    // If $user is null, try to get from Auth facade
    if (!$user) {
        $user = Auth::user();
        if (!$user) {
            \Log::warning('No authenticated user for user-notifications channel');
            return false;
        }
    }
    
    // User can only listen to their own notifications
    $isAuthorized = (int)$user->id === (int)$userId;
    
    \Log::info('User notifications channel authorization', [
        'userId' => $userId,
        'authUserId' => $user->id,
        'isAuthorized' => $isAuthorized
    ]);
    
    return $isAuthorized;
});
Broadcast::channel('user-notifications.{userId}', function ($user, $userId) {
    // Debug: Log authentication attempt
    \Log::info('User notifications channel auth attempt', [
        'userId' => $userId,
        'user_from_param' => $user ? $user->id : null,
        'auth_check' => Auth::check(),
        'auth_user' => Auth::check() ? Auth::id() : null
    ]);
    
    // If $user is null, try to get from Auth facade
    if (!$user) {
        $user = Auth::user();
        if (!$user) {
            \Log::warning('No authenticated user for user-notifications channel');
            return false;
        }
    }
    
    // User can only listen to their own notifications
    $isAuthorized = (int)$user->id === (int)$userId;
    
    \Log::info('User notifications channel authorization', [
        'userId' => $userId,
        'authenticatedUserId' => $user->id,
        'isAuthorized' => $isAuthorized
    ]);
    
    return $isAuthorized;
});
