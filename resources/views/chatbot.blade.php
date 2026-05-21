@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto mt-10 bg-white shadow-lg rounded-xl overflow-hidden">

    <!-- HEADER -->
    <div class="bg-blue-600 text-white p-4 flex items-center gap-2">
        💬 <h2 class="text-lg font-bold">Chatbot ImmoPrestige</h2>
    </div>

    <!-- MESSAGES -->
    <div id="messages"
         class="h-[400px] overflow-y-auto p-4 bg-gray-50 space-y-2">
    </div>

    <!-- INPUT -->
    <div class="p-3 border-t bg-white flex items-center gap-2">

        <!-- INPUT SMALL -->
        <input id="msg"
               type="text"
               placeholder="اكتب سؤالك..."
               class="flex-1 border border-gray-300 rounded-full px-4 py-2 text-sm
                      focus:outline-none focus:ring-2 focus:ring-blue-500">

        <!-- SEND SMALL BUTTON -->
        <button onclick="send()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full
                       text-sm transition duration-200">
            Send
        </button>

    </div>

</div>

<script>
function send() {

    let message = document.getElementById('msg').value;
    if (message.trim() === "") return;

    let box = document.getElementById('messages');

    // USER MESSAGE
    box.innerHTML += `
        <div class="text-right mb-2">
            <span class="bg-blue-500 text-white px-3 py-2 rounded-lg inline-block">
                ${message}
            </span>
        </div>
    `;

    box.scrollTop = box.scrollHeight;

    // SEND TO BACKEND
    fetch('/chatbot', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ message: message })
    })
    .then(res => res.json())
    .then(data => {

        box.innerHTML += `
            <div class="text-left mb-2">
                <span class="bg-gray-200 px-3 py-2 rounded-lg inline-block">
                    ${data.reply}
                </span>
            </div>
        `;

        box.scrollTop = box.scrollHeight;
    });

    document.getElementById('msg').value = "";
}
</script>

@endsection