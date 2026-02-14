function login(){

 const u=document.getElementById("username").value;
 const p=document.getElementById("password").value;

 fetch("login_process.php",{
   method:"POST",
   headers:{"Content-Type":"application/x-www-form-urlencoded"},
   body:`username=${u}&password=${p}`
 })
 .then(r=>r.json())
 .then(res=>{
    if(res.status==="ok"){
        location.href="dashboard.php";
    }else{
        loginError.innerText="Login gagal!";
    }
 })
}
