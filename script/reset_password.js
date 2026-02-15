function checkPassword() {
    let newPassword = document.getElementById("newPassword").value;
    let confirm_password = document.getElementById("confirm_password").value;
    console.log(newPassword,confirm_password);
    let message = document.getElementById("message");

    if(newPassword.length != 0){
        if(newPassword == confirm_password){
            document.getElementById("message").style.color = "green";
            message.textContent = "Password's Match";
        }else{
            document.getElementById("message").style.color = "red";
            message.textContent = "Password don't Match";
        }
    }
}