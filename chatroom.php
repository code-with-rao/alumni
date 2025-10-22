<?php
session_start();
if(!isset($_SESSION['login_id'])){
    header('Location: admin/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Chatroom</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
  <style>
    #messages { height: 400px; overflow-y: scroll; border: 1px solid #ccc; padding: 10px; }
    .msg { margin-bottom: 5px; }
    .msg strong { color: #007bff; }
  </style>
</head>
<body>
<div class="container mt-4">
  <h3>Chatroom</h3>
  <div id="messages"></div>
  <form id="chatForm" class="mt-3">
    <div class="input-group">
      <input type="text" id="message" class="form-control" placeholder="Type your message..." required>
      <button class="btn btn-primary">Send</button>
    </div>
  </form>
</div>
<script>
async function fetchMessages(){
  const res = await fetch('fetch_messages.php');
  const data = await res.json();
  const box = document.getElementById('messages');
  box.innerHTML = '';
  data.forEach(m=>{
    const div = document.createElement('div');
    div.className = 'msg';
    div.innerHTML = '<strong>'+m.user_name+':</strong> '+m.message+' <small class="text-muted">('+m.created_at+')</small>';
    box.appendChild(div);
  });
  box.scrollTop = box.scrollHeight;
}
setInterval(fetchMessages,2000);
fetchMessages();

document.getElementById('chatForm').addEventListener('submit', async e=>{
  e.preventDefault();
  const msg = document.getElementById('message').value;
  await fetch('send_message.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'message='+encodeURIComponent(msg)});
  document.getElementById('message').value='';
  fetchMessages();
});
</script>
</body>
</html>
