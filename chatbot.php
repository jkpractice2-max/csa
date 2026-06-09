<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,
initial-scale=1.0">

<title>AI Chatbot</title>

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- Bootstrap Icons -->

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background: #f5f5f5;
}

/* Floating Button */

.chat-btn{
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: #0d6efd;
    color: white;
    border: none;
    font-size: 30px;
    z-index: 999;
}

/* Chat Box */

.chat-box{
    position: fixed;
    bottom: 100px;
    right: 20px;
    width: 350px;
    background: white;
    border-radius: 20px;
    display: none;
    overflow: hidden;
    box-shadow: 0px 0px 20px rgba(3, 3, 3, 0.3);
}

/* Header */

.chat-header{
    background: #0d6efd;
    color: white;
    padding: 15px;
}

/* Body */

.chat-body{
    height: 400px;
    padding: 15px;
    overflow-y: auto;
    background: #f8f9fa;
}

/* Messages */

.user-msg{
    background: #103873;
    color: white;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 10px;
    text-align: right;
}

.bot-msg{
    background: #32423b;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 10px;
}

/* Footer */

.chat-footer{
    padding: 10px;
    background: white;
}

</style>

</head>

<body>

<!-- Floating Button -->

<button class="chat-btn"
onclick="toggleChat()">

<i class="bi bi-chat-dots-fill"></i>

</button>

<!-- Chat Box -->

<div class="chat-box"
id="chatBox">

<!-- Header -->

<div class="chat-header">

<h5>

<i class="bi bi-robot"></i>

AI Assistant

</h5>

</div>

<!-- Chat Body -->

<div class="chat-body"
id="chatBody">

<div class="bot-msg">

Hello 👋 <br>

How can I help you today?

</div>

</div>

<!-- Footer -->

<div class="chat-footer">

<div class="input-group">

<input type="text"
id="message"
class="form-control"
placeholder="Type message...">

<button class="btn btn-primary"
onclick="sendMessage()">

Send

</button>
<button class="btn btn-danger"
onclick="startVoice()">

🎤

</button>

</div>

</div>

</div>

<!-- JavaScript -->

<script>

// Toggle Chat

function toggleChat()
{
    var box =
    document.getElementById("chatBox");

    if(box.style.display == "block")
    {
        box.style.display = "none";
    }
    else
    {
        box.style.display = "block";
    }
}

// Send Message

function sendMessage()
{
    var input =
    document.getElementById("message");

    var msg = input.value;

    if(msg == "")
    {
        return;
    }

    var chatBody =
    document.getElementById("chatBody");

    // User Message

    chatBody.innerHTML +=
    `<div class="user-msg">
    ${msg}
    </div>`;

    // AJAX Request

    var xhr = new XMLHttpRequest();

    xhr.open("POST",
    "chat-response.php",
    true);

    xhr.setRequestHeader(
    "Content-type",
    "application/x-www-form-urlencoded");

    xhr.onload = function()
    {
        chatBody.innerHTML +=
        `<div class="bot-msg">
        ${this.responseText}
        </div>`;

        // Voice Reply
        speakText(this.responseText);

        chatBody.scrollTop =
        chatBody.scrollHeight;
    }

    xhr.send("message="+msg);

    input.value = "";
}

// Voice Recognition

function startVoice()
{
    var recognition =
    new webkitSpeechRecognition();

    recognition.lang = "hi-IN";

    recognition.start();

    recognition.onresult =
    function(event)
    {
        var text =
        event.results[0][0].transcript;

        document.getElementById(
        "message").value = text;

        sendMessage();
    };
}

// Voice Reply Function

function speakText(text)
{
    var speech =
    new SpeechSynthesisUtterance();

    speech.text = text;

    speech.lang = "en-US";

    speech.volume = 1;

    speech.rate = 1;

    speech.pitch = 1;

    window.speechSynthesis
    .speak(speech);
}
</script>

</body>
</html>