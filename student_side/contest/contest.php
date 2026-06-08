<?php
require '../../admin_side/contests/db_config3.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../student/base.php');
    exit;
}

$res = mysqli_query($con, "SELECT * FROM contests ORDER BY start_datetime ASC");
$data = [];
while($r = mysqli_fetch_assoc($res)) $data[] = $r;
?>
<?php require('../student/header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Contests</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="../student/style.css">
<link rel="stylesheet" href="../css/command.css">


<style>
body{background:#eef2f7;font-family:'Segoe UI';margin:0;padding:0}
.container{max-width:1200px}

/* Section styling */
.section{padding:25px;border-radius:18px;margin-bottom:35px;position:relative}
.up{background:#e3f2fd}
.on{background:#e8f5e9}
.ex{background:#ffebee}

/* Scroll wrapper */
.scroll{
  display:flex;
  gap:20px;
  overflow-x:auto;
  scroll-snap-type:x mandatory;
  padding-bottom:10px;
}
.scroll::-webkit-scrollbar{height:8px}
.scroll::-webkit-scrollbar-thumb{background:#1976d2;border-radius:4px}

/* Card styling */
.card{
  flex:0 0 calc((100% - 40px)/3);
  scroll-snap-align:start;
  border-radius:16px;
  box-shadow:0 12px 28px rgba(0,0,0,.1);
  padding:15px;
  background:white;
  min-width:0;
}



.badge-up{background:#1976d2;color:white;padding:3px 8px;border-radius:12px}
.badge-on{background:#2e7d32;color:white;padding:3px 8px;border-radius:12px}
.badge-ex{background:#c62828;color:white;padding:3px 8px;border-radius:12px}

.search{max-width:400px;margin-bottom:20px;}

/* Buttons */
.btn-copy{margin-top:5px;margin-right:5px}
.time-left{font-weight:600;margin-top:5px;color:#0d47a1}

/* Scroll indicator */
.scroll-indicator{
  position:absolute;
  bottom:5px; left:0; width:100%; height:4px;
  background:rgba(0,0,0,0.1);
  border-radius:2px;
}
.scroll-indicator-bar{
  height:100%;
  width:0%;
  background:#1976d2;
  border-radius:2px;
  transition: width 0.2s;
}
</style>
</head>
<body>
<div class="container py-4">

<!-- Analytics -->
<div class="row text-center mb-4">
<div class="col">Total <b id="tTotal"></b></div>
<div class="col text-primary">Upcoming <b id="tUp"></b></div>
<div class="col text-success">Ongoing <b id="tOn"></b></div>
<div class="col text-danger">Expired <b id="tEx"></b></div>
</div>

<input type="text" id="search" class="form-control search" placeholder="🔍 Search contest by link...">

<div class="section up">
<h5>⏳ Upcoming</h5>
<div class="scroll" id="up"></div>
<div class="scroll-indicator"><div class="scroll-indicator-bar" id="up-bar"></div></div>
</div>

<div class="section on">
<h5>🔥 Ongoing</h5>
<div class="scroll" id="on"></div>
<div class="scroll-indicator"><div class="scroll-indicator-bar" id="on-bar"></div></div>
</div>

<div class="section ex">
<h5>⛔ Expired</h5>
<div class="scroll" id="ex"></div>
<div class="scroll-indicator"><div class="scroll-indicator-bar" id="ex-bar"></div></div>
</div>

</div>

<script>
const contests = <?= json_encode($data) ?>;

// Generate card HTML
function card(c){
    let now = new Date();
    let start = new Date(c.start_datetime);
    let end = new Date(c.end_datetime);
    let showNotify = (now < end); // only upcoming/ongoing
    return `
    <div class="card" data-link="${c.link.toLowerCase()}" id="card-${c.sr_no}">
        <div class="d-flex justify-content-between"><b>${c.description}</b></div>
        <small>
            Link: <a href="${c.link}" target="_blank">${c.link}</a><br>
            Contact: <a href="tel:${c.contact_number}">${c.contact_number}</a><br>
            Start: ${c.start_datetime}<br>
            End: ${c.end_datetime}
        </small>
        <span class="badge mt-2" id="status-${c.sr_no}"></span>
        <div class="time-left d-none" id="time-${c.sr_no}"></div>
        ${showNotify ? `<button class="btn btn-sm btn-outline-primary mt-2"
                id="notify-btn-${c.sr_no}"
                onclick="notifyContest('${c.sr_no}')">
            🔔 Notify
        </button>
        ` : ''}
        <div class="mt-2">
            <a class="btn btn-sm btn-outline-success btn-copy" href="${c.link}" target="_blank">🔗 Open Link</a>
            <button class="btn btn-sm btn-outline-primary btn-copy" onclick="copyLink('${c.link}')">📋 Copy Link</button>
        </div>
    </div>`;
}

// Copy link
function copyLink(link){
    navigator.clipboard.writeText(link);
}


//------------------------------------------------------------------------------------------------------
const notifyIntervals = {};
const upcomingFlags = {};


function notifyContest(id){
    const c = contests.find(x => x.sr_no == id);
    if(!c) return;

    const btn = document.getElementById("notify-btn-"+id);

    // 🔴 STOP
    if(notifyIntervals[id]){
        clearInterval(notifyIntervals[id]);
        delete notifyIntervals[id];
        delete upcomingFlags[id];
        localStorage.removeItem("contest_notify_"+id);

        new Notification("Contest Reminder", {
            body: "Notification system has been stopped."
        });

        if(btn){
            btn.innerText = "🔔 Notify";
            btn.classList.remove("btn-danger");
            btn.classList.add("btn-outline-primary");
        }
        return;
    }

    if(!("Notification" in window)){
        alert("Your browser does not support notifications.");
        return;
    }

    if(Notification.permission !== "granted"){
        Notification.requestPermission().then(p=>{
            if(p === "granted") notifyContest(id);
        });
        return;
    }

    const start = new Date(c.start_datetime);
    const end   = new Date(c.end_datetime);

    function formatTime(ms){
        let m = Math.floor(ms/60000);
        let h = Math.floor(m/60);
        let d = Math.floor(h/24);
        return (d?d+" day ":"")+(h%24?h%24+" hr ":"")+(m%60+" min");
    }

    function show(msg){
        new Notification("Contest Reminder", { body: msg });
    }

    // confirmation
    show("Notification system activated.");

    upcomingFlags[id] = { oneHour:false, fiveMin:false };
    localStorage.setItem("contest_notify_"+id, "on");

    notifyIntervals[id] = setInterval(()=>{
        let now = new Date();

        if(now > end){
            clearInterval(notifyIntervals[id]);
            delete notifyIntervals[id];
            localStorage.removeItem("contest_notify_"+id);
            return;
        }

        let diffStart = start - now;
        let diffEnd   = end - now;

        // 🔵 UPCOMING
           
            if(diffStart > 0){

                // exactly around 1 hour before
                if(
                    diffStart <= 60 * 60000 &&
                    diffStart > 58 * 60000 &&
                    !upcomingFlags[id].oneHour
                ){
                    show("Contest will start in 1 hour.");
                    upcomingFlags[id].oneHour = true;
                }

                // exactly around 5 minutes before
                if(
                    diffStart <= 5 * 60000 &&
                    diffStart > 3 * 60000 &&
                    !upcomingFlags[id].fiveMin
                ){
                    show("Contest will start in 5 minutes.");
                    upcomingFlags[id].fiveMin = true;
                }

                return; // no repeat
            }


        // 🔥 ONGOING
        show(`Contest is ongoing. Time remaining: ${formatTime(diffEnd)}.`);
    }, 60000);

    if(btn){
        btn.innerText = "🔕 Stop Notify";
        btn.classList.remove("btn-outline-primary");
        btn.classList.add("btn-danger");
    }
}



// Render all sections
function renderSections(){
    up.innerHTML=on.innerHTML=ex.innerHTML="";
    let now = new Date(),U=0,O=0,E=0;
    contests.forEach(c=>{
        let start = new Date(c.start_datetime), end = new Date(c.end_datetime);
        if(now < start){up.innerHTML+=card(c);U++}
        else if(now <= end){on.innerHTML+=card(c);O++}
        else{ex.innerHTML+=card(c);E++}
    });
    tTotal.innerText=contests.length;
    tUp.innerText=U; tOn.innerText=O; tEx.innerText=E;
}

// Update countdown, status & auto move + analytics
function updateStatus(){
    let now = new Date();
    let U=0,O=0,E=0;

    contests.forEach(c=>{
        let start = new Date(c.start_datetime), end = new Date(c.end_datetime);
        let statusEl = document.getElementById("status-"+c.sr_no);
        let timeEl = document.getElementById("time-"+c.sr_no);
        let cardEl = document.getElementById("card-"+c.sr_no);
        if(!statusEl || !cardEl) return;

        let prevParent = cardEl.parentNode.id;
        let newParent;
        let diff;

        if(now < start){diff = start-now; statusEl.className="badge badge-up"; statusEl.innerText="Upcoming"; newParent="up"; U++;}
        else if(now <= end){diff = end-now; statusEl.className="badge badge-on"; statusEl.innerText="Ongoing"; newParent="on"; O++;}
        else{diff = 0; statusEl.className="badge badge-ex"; statusEl.innerText="Expired"; timeEl.innerText="Ended"; newParent="ex"; E++;}

        // Move card if parent changed
        if(prevParent !== newParent) document.getElementById(newParent).appendChild(cardEl);

        // Update countdown text
        if(diff>0){
            let m=Math.floor(diff/60000),h=Math.floor(m/60),d=Math.floor(h/24);
            timeEl.innerText=(d?d+"d ":"")+(h%24?h%24+"h ":"")+(m%60+"m");
        }
    });

    // Update analytics counters in real-time
    tTotal.innerText = contests.length;
    tUp.innerText = U;
    tOn.innerText = O;
    tEx.innerText = E;

    // Update scroll indicators
    updateScrollIndicator("up","up-bar");
    updateScrollIndicator("on","on-bar");
    updateScrollIndicator("ex","ex-bar");
}

// Scroll indicator
function updateScrollIndicator(scrollId,barId){
    let scroll = document.getElementById(scrollId);
    let bar = document.getElementById(barId);
    if(!scroll || !bar) return;
    let percent = (scroll.scrollLeft / (scroll.scrollWidth - scroll.clientWidth))*100;
    bar.style.width = percent+"%";
}

// Attach scroll event to update indicator
["up","on","ex"].forEach(id=>{
    let scroll = document.getElementById(id);
    scroll.addEventListener("scroll",()=>updateScrollIndicator(id,id+"-bar"));
});

// Initial render
renderSections();
updateStatus();
setInterval(updateStatus,1000);

// Search by link
search.oninput = ()=>{
    let val = search.value.toLowerCase();
    document.querySelectorAll(".card").forEach(c=>{
        c.style.display = c.dataset.link.includes(val) ? "" : "none";
    });
}

window.addEventListener("load", ()=>{
    contests.forEach(c=>{
        if(localStorage.getItem("contest_notify_"+c.sr_no) === "on"){
            setTimeout(()=>notifyContest(c.sr_no), 500);
        }
    });
});

</script>
</body>
</html>
