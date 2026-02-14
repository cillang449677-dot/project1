function loadPage(page){

 fetch("pages/"+page+".php")
  .then(r=>r.text())
  .then(html=>{
     document.getElementById("mainContent").innerHTML=html;
  });

}
