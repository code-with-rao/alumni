Chatroom Add-on for Alumni Management System

Files included:
- chatroom.php         (Chat UI page)
- fetch_messages.php   (Returns latest messages as JSON)
- send_message.php     (Handles sending messages)
- chat_messages.sql    (SQL schema for chat_messages table)

Installation:
1. Copy these files into your /alumni/ folder.
2. In phpMyAdmin (or MySQL), run the query inside chat_messages.sql on your alumni_db database.
   Or simply visit fetch_messages.php once, it will auto-create the table.
3. In header.php navigation, add a menu link to chatroom.php:
   <li><a href="chatroom.php">Chatroom</a></li>

Login is required: chatroom uses $_SESSION['login_id'] and $_SESSION['login_name'].
