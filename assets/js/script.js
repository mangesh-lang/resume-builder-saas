function filterTemplates(type){
    const cards = document.querySelectorAll('.filter-card');
    const buttons = document.querySelectorAll('.filter-buttons button');

    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');

    cards.forEach(card => {
        if(type === 'all' || card.dataset.type === type){
            card.style.display = 'block';
        }else{
            card.style.display = 'none';
        }
    });
}


// Dark mode
document.addEventListener("DOMContentLoaded", function(){
    const btn = document.createElement("button");
    btn.className = "dark-toggle";
    btn.innerHTML = "🌙 Dark";
    document.body.appendChild(btn);

    if(localStorage.getItem("darkMode") === "yes"){
        document.body.classList.add("dark-mode");
        btn.innerHTML = "☀️ Light";
    }

    btn.addEventListener("click", function(){
        document.body.classList.toggle("dark-mode");
        if(document.body.classList.contains("dark-mode")){
            localStorage.setItem("darkMode", "yes");
            btn.innerHTML = "☀️ Light";
        }else{
            localStorage.setItem("darkMode", "no");
            btn.innerHTML = "🌙 Dark";
        }
    });
});

// AI summary
function generateSummary(){
    const jobTitle = document.getElementById("job_title")?.value || "";
    const skills = document.getElementById("skills")?.value || "";
    const status = document.getElementById("aiStatus");
    const summary = document.getElementById("summary");

    if(status){ status.innerHTML = " Generating..."; }

    const formData = new FormData();
    formData.append("job_title", jobTitle);
    formData.append("skills", skills);

    fetch("ai-summary.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(summary && data.summary){
            summary.value = data.summary;
        }
        if(status){
            status.innerHTML = data.status === "demo" ? " Demo summary generated. Add API key for real AI." : " Done.";
        }
    })
    .catch(() => {
        if(status){ status.innerHTML = " Error generating summary."; }
    });
}

// Drag and drop section order
document.addEventListener("DOMContentLoaded", function(){
    const list = document.getElementById("sectionList");
    const input = document.getElementById("section_order");
    if(!list || !input) return;

    let dragged = null;

    list.querySelectorAll("li").forEach(item => {
        item.addEventListener("dragstart", function(){
            dragged = this;
        });

        item.addEventListener("dragover", function(e){
            e.preventDefault();
        });

        item.addEventListener("drop", function(){
            if(dragged && dragged !== this){
                list.insertBefore(dragged, this);
                updateOrder();
            }
        });
    });

    function updateOrder(){
        const order = Array.from(list.querySelectorAll("li")).map(li => li.dataset.section);
        input.value = order.join(",");
    }
});
