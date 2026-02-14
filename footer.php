<!-- FOOTER -->

<footer style="
position:fixed;
bottom:0;
left:220px;
right:0;
background:#111827;
color:#fff;
text-align:center;
padding:8px;
font-size:12px;
z-index:1000;">
System Monitoring AHU © <?php echo date('Y'); ?> - Engineering Utility
</footer>

<!-- GLOBAL SCRIPT -->

<script>
// Detect Mobile Mode
const isMobile = window.innerWidth < 768;
if(isMobile){
    document.body.classList.add("mobile");
}

// Global Auto Refresh (optional)
function autoRefreshPage(interval=60000){
    setTimeout(()=>location.reload(), interval);
}
// aktifkan jika diperlukan
// autoRefreshPage();

// Loading indicator (optional)
function showLoading(){
    let load = document.createElement("div");
    load.id="loading";
    load.style="
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    background:rgba(255,255,255,0.7);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:20px;
    z-index:9999";
    load.innerHTML="Loading data...";
    document.body.appendChild(load);
}

function hideLoading(){
    let load=document.getElementById("loading");
    if(load) load.remove();
}
</script>

</body>
</html>
