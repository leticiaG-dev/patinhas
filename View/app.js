var btnci = document.querySelector("#signci");
var btnon = document.querySelector("#signon");
var body = document.querySelector("body");

btnci.addEventListener("click",function (){
    body.className = "sign-ci-js";
})

btnon.addEventListener("click", function (){
    body.className = "sign-on-js";
})

