const pass = document.getElementById("password");
const msg = document.getElementById("msg");

if(pass){
pass.addEventListener("keyup", () => {
    let v = pass.value;

    if(v.length < 6){
        msg.textContent = "❌ Mínimo 6 caracteres";
        msg.style.color = "red";
    } 
    else if(!/[A-Z]/.test(v)){
        msg.textContent = "⚠️ Agrega una mayúscula";
        msg.style.color = "orange";
    } 
    else if(!/[0-9]/.test(v)){
        msg.textContent = "⚠️ Agrega un número";
        msg.style.color = "orange";
    } 
    else {
        msg.textContent = "✅ Contraseña segura";
        msg.style.color = "green";
    }
});
}