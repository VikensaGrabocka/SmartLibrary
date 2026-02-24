document.addEventListener('DOMContentLoaded', function(){
    //The event of the form submission when the user registers is handled here
    document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const firstname = document.getElementById('firstname').value.trim();
    const lastname = document.getElementById('lastname').value.trim();
    const birthdate = document.getElementById('birthdate').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const street = document.getElementById('street').value.trim();
    const city = document.getElementById('city').value.trim();
    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;


    //Input validation
    if (!username || !email || !phone || !firstname || !lastname || !birthdate || !street || !city) {
        document.getElementById('message').innerText = "Please fill in all fields.";
        return;
    }

    const today = new Date();
    const dateOfBirth = new Date(birthdate);

    if(dateOfBirth >= today){
        document.getElementById('message').innerText = "Birth date must be in the past.";
        return;
    }

    if((today.getFullYear() - dateOfBirth.getFullYear()) < 6){
        document.getElementById('message').innerText = "You should be at least 6 years old to create an account!";
        return;
    }

    if (password !== confirmPassword) {
        document.getElementById('message').innerText = "Passwords do not match.";
        return;
    }

    const form = this;
    const formData = new FormData(form);

    fetch('api/registerAPI.php', {
        method: 'POST',
        body: formData
    })
    .then(result => result.json())
    .then(data => {
        document.getElementById('message').innerText = data.message;
        if(data.success){
            window.location.href = 'reader.php';
        }
    }).catch(error => console.error(error)); 

    });
    
});

