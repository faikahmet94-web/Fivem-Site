window.addEventListener("scroll",()=>{

    const navbar=document.querySelector(".navbar");

    navbar.classList.toggle("active",window.scrollY>50);

});

const cards=document.querySelectorAll(".glass-card");

cards.forEach(card=>{

    card.addEventListener("mousemove",(e)=>{

        const rect=card.getBoundingClientRect();

        const x=e.clientX-rect.left;
        const y=e.clientY-rect.top;

        card.style.background=
        `radial-gradient(circle at ${x}px ${y}px,
        rgba(255,0,204,.15),
        rgba(255,255,255,.05))`;

    });

});

const reveals=document.querySelectorAll(".glass-card,.hero-content,.footer");

window.addEventListener("scroll",reveal);

function reveal(){

    reveals.forEach(el=>{

        const windowHeight=window.innerHeight;

        const revealTop=el.getBoundingClientRect().top;

        const revealPoint=120;

        if(revealTop<windowHeight-revealPoint){

            el.classList.add("active-reveal");

        }

    });

}

reveal();