function checkPassword() {
    let password1 = document.getElementById("password1").value;
    let re_password = document.getElementById("re_password").value;
    console.log(password1,re_password);
    let message = document.getElementById("message");

    if(password1.length != 0){
        if(password1 == re_password){
            document.getElementById("message").style.color = "green";
            message.textContent = "Password's Match";
        }else{
            document.getElementById("message").style.color = "red";
            message.textContent = "Password don't Match";
        }
    }
}