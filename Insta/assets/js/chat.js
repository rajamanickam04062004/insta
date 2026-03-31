setInterval(()=>{
 fetch("ajax/fetch_messages.php?user="+receiver)
 .then(res=>res.text())
 .then(data=>{
     document.getElementById("chat-box").innerHTML=data;
 });
},1000);

function sendMessage(){
 let msg=document.getElementById("msg").value;

 fetch("ajax/send_message.php",{
     method:"POST",
     headers:{"Content-Type":"application/x-www-form-urlencoded"},
     body:"msg="+msg+"&receiver="+receiver
 });

 document.getElementById("msg").value="";
}