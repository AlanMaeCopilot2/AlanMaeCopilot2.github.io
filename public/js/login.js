document.getElementById("formLogin").addEventListener("submit", function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch("../ajax/login.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(text => {
        try {
            let data = JSON.parse(text);
            let mensaje = document.getElementById("mensaje");
            if (data.status === "success") {
                mensaje.innerHTML = "<p style='color:green'>" + data.message + "</p>";
                setTimeout(() => {
                    window.location.href = "/MyReminder/app/vistas/dashboard.php";
                }, 1000);
            } else {
                mensaje.innerHTML = "<p style='color:red'>" + data.message + "</p>";
            }
        } catch (e) {
            console.log("Respuesta del servidor:", text);
            document.getElementById("mensaje").innerHTML = "<p style='color:red'>Error del servidor: respuesta inválida</p>";
        }
    })
    .catch(error => {
        console.error("Error:", error);
        document.getElementById("mensaje").innerHTML = "<p style='color:red'>Error de conexión</p>";
    });
});