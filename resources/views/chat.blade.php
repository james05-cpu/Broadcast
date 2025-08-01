<!DOCTYPE html>
<html>
<head>
    <title>Laravel Real-time Chat</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
<div class="chat-container">
    <h2>Chat Room</h2>

    <div id="messages">
        @foreach($messages as $msg)
            <div><strong>{{ $msg['username'] }}:</strong> {{ $msg['message'] }}</div>
        @endforeach
    </div>

    <div id="typing"></div>

    <form id="chat-form">
        <input type="text" id="username" placeholder="Username" required>
        <input type="text" id="message" placeholder="Type a message..." required autocomplete="off">
        <button type="submit">Send</button>
    </form>
</div>

<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script>
    Pusher.logToConsole = false;

    const pusher = new Pusher('{{ env('PUSHER_APP_KEY') }}', {
        cluster: '{{ env('PUSHER_APP_CLUSTER') }}',
        forceTLS: true
    });

    const channel = pusher.subscribe('chat');

    channel.bind('App\\Events\\MessageSent', function(data) {
        const messages = document.getElementById('messages');
        messages.innerHTML += `<div><strong>${data.username}:</strong> ${data.message}</div>`;
        document.getElementById('typing').innerText = '';
    });

    const form = document.getElementById('chat-form');
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const username = document.getElementById('username').value;
        const message = document.getElementById('message').value;

        await fetch('/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ username, message })
        });

        document.getElementById('message').value = '';
    });

    // Typing indicator
    const messageInput = document.getElementById('message');
    messageInput.addEventListener('input', () => {
        document.getElementById('typing').innerText = 'Typing...';
        setTimeout(() => {
            document.getElementById('typing').innerText = '';
        }, 1000);
    });
</script>
</body>
</html>
