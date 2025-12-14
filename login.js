document.getElementById("loginForm").addEventListener("submit", e => {
    e.preventDefault();

    fetch("login.php", {
        method: "POST",
        body: new FormData(e.target)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // 🔥 REDIRIGE A UNA PÁGINA DEL MISMO PROYECTO
            window.location.href = "index.html";
        } else {
            alert(data.error);
        }
    })
    .catch(err => console.error("Error:", err));
});
