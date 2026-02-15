document.querySelector('#loginForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent form submission
    
    const formData = new FormData(this);
    
    fetch('login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Login successful!');
            // Redirect or handle successful login
        } else {
            alert('Invalid username or password');
        }
    })
    .catch(error => console.error('Error:', error));
});
