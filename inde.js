//Js on home page
//function changetoggle on menu button
function changetoggle(){
    let menu = document.querySelector(".menu");
    if(menu.style.display === "none"){
        menu.style.display = "block";
    }
    else{
        menu.style.display = "none  ";
    }
}

function changemenu(){
    let menu = document.querySelector("#admin");
    menu.classList.toggle("d-none");
}
function darkmode(){
    let body = document.querySelector("body");
    let header= document.querySelector("header");
    let links= document.querySelector("links")

    if(body.style.backgroundColor="rgb(108, 150, 187)"){
        body.style.backgroundColor=" rgb(39, 38, 38)";
        body.style.color="white";
        document.querySelector(".copy-right").style.color="white";
    

    }
   
    
           
}
//lesson page on learnmore button
function learnMore(){
    const learnmore_content=document.querySelector(".display");
    const learnmore=document.querySelector(".learn-more");
    
    if((learnmore_content.style.display === "none") && (learnmore.style.display==="block")){
        learnmore_content.style.display="block";
        learnmore.style.display="none";
    }else{
        learnmore_content.style.display="none";
        learnmore.style.display="block";
    }
    //else if(learnmore.style.display="block"){
       // learnmore.style.display="none";
   // }
    
}
//js on login page
function login(){
    window.location.href = "login.php";
}
function signUp(){
    window.location.href = "sign-up.php";
}
//on book page for buy
function buy(){
    window.location.href = "sign-up.php";
}
function check(){
    alert("Verify if you have any account in our website if it is not go on Sign up")
}



function shareVideo(link) {
    navigator.clipboard.writeText(link);
    alert("Video link copied to clipboard!");
}


function shareVideo(link) {
    if (navigator.share) {
        navigator.share({
            title: "Check this lesson",
            url: link
        });
    } else {
        navigator.clipboard.writeText(link);
        alert("Link copied!");
    }
}

// ===== SHARE FUNCTION =====
function openShare(videoId) {
    const url = "https://youtu.be/" + videoId;

    document.getElementById("shareModal").style.display = "block";
    document.getElementById("shareWhatsapp").href =
        "https://wa.me/?text=" + encodeURIComponent(url);

    document.getElementById("shareFacebook").href =
        "https://www.facebook.com/sharer/sharer.php?u=" + encodeURIComponent(url);

    document.getElementById("shareTwitter").href =
        "https://twitter.com/intent/tweet?url=" + encodeURIComponent(url);

    document.getElementById("shareInstagram").href =
        "https://twitter.com/intent/tweet?url=" + encodeURIComponent(url);

        // Instagram (Copy + Open Instagram)
    document.getElementById("shareInstagram").onclick = function () {
        navigator.clipboard.writeText(url);
        alert("Link copied! Now paste it in Instagram.");
        window.open("https://www.instagram.com/", "_blank");
    };
    
    document.getElementById("copyLink").onclick = function () {
        navigator.clipboard.writeText(url);
        alert("Link copied: " + url);
    };
}

function closeShare() {
    document.getElementById("shareModal").style.display = "none";
}

// ===== COMMENT FUNCTION =====




function openComment(id) {
    var box = document.getElementById("commentBox-" + id);
    if (box.style.display === "none") {
        box.style.display = "block";
    } else {
        box.style.display = "none";
    }
}

//images open
function showImage(src){
    document.getElementById("imageViewer").style.display = "flex";
    document.getElementById("fullImage").src = src;
}

function closeImage(){
    document.getElementById("imageViewer").style.display = "none";
}

//download linked
function downloadVideo(link){

    // ✅ Copy link to clipboard
    navigator.clipboard.writeText(link).then(function(){
        alert("Video link copied! Now paste it if needed.");
    });

    // ✅ Open SaveFrom in new tab
    window.open("https://en.savefrom.net/", "_blank");
}
