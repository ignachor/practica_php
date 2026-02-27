const form = document.querySelector("form");


form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const fd = new FormData(form);
    const nombre = fd.get("nombre").trim();
    const edad = Number(fd.get("edad"));

if (!nombre || !edad || edad <=0) {
    alert("Por favor, ingresa un nombre y una edad válidos.");
    return;
}

const res = await fetch ("api.php", {
    method: "POST",
    body: df
});

const txt = await res.text();
alert(txt);

});