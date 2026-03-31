// LIKE
function likePost(id){
    fetch("ajax/like.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"post_id="+id
    });
}

// INFINITE SCROLL
let page=1;
window.onscroll=function(){
 if(window.innerHeight+window.scrollY>=document.body.offsetHeight){
     page++;
     fetch("ajax/load_posts.php?page="+page)
     .then(res=>res.text())
     .then(data=>{
         document.getElementById("feed").innerHTML+=data;
     });
 }
}

// NOTIFICATIONS (LIVE)
setInterval(()=>{
 fetch("ajax/fetch_notifications.php")
 .then(res=>res.text())
 .then(data=>{
     document.getElementById("notif").innerHTML=data;
 });
},3000);