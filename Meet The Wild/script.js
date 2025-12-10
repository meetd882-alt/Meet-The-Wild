let slides = document.querySelectorAll(".hero-slide");
let index = 0;
slides.forEach((s,i)=> i!=0 ? s.style.display="none": s.style.display="block");
setInterval(()=>{
    slides[index].style.display="none";
    index = (index+1) % slides.length;
    slides[index].style.display="block";
},10000);
