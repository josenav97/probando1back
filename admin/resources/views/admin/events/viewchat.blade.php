@extends('admin.layouts.master')
@section('main-content')
<style>
    .chat-container {
        height: 80vh;
        display: flex;
        flex-direction: column;
    }
    .chat-messages {
        overflow-y: auto;
        flex-grow: 1;
        padding: 1rem;
        border: 1px solid #ddd;
        border-radius: .25rem;
    }
    .message {
        margin-bottom: 1rem;
    }
    .message.admin {
        text-align: right;
    }
    .message.user {
        text-align: left;
    }
</style>
    <!-- Content Header (Page header) -->
    <section class="content">
        <div class="container-fluid">
            <div class="container mt-4">
                <h2 class="mb-4">Chat View</h2>
                <div class="chat-container">
                    <div class="chat-messages">
                        @foreach ($messages as $message)
                            <div class="message {{ $message->sender_id }}">
                                <div class="d-flex align-items-center mb-2">
                                    <strong class="me-2">{{ $message->sender->fname ?? 'Usuario desconocido' }} => {{ $message->receiver->fname ?? 'Usuario desconocido' }}:</strong>
                                    <span>{{ $message->message_text }}</span>
                                </div>
                                <small class="text-muted">{{ $message->created_at->format('H:i') }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
@endsection
