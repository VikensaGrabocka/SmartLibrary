document.addEventListener('DOMContentLoaded', function(){
    const settingsForm = document.getElementById('settingsForm');
    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const phone = document.getElementById('phone');
   
    //Display the current user's data in the form fields when the page loads
    fetch('api/settingsAPI.php?action=getLoggedInUserData',{
        method: 'GET',
    })
    .then(results=>results.json())
    .then(data =>{
        name.value = data.name +" "+ data.surname;
        email.value = data.email;
        phone.value = data.phone;
    })
    .catch(error=>console.error(error));

    //The event of updating a user's data is handled here
    settingsForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('email').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const new_password = document.getElementById('new_password').value;
        const confirm_password = document.getElementById('confirm_password').value;

        //Input validation
        let errors = [];
		if(!email) errors.push('Email is required');
		if(!phone) errors.push('Phone is required');
		
        if(new_password){
            if(new_password !== confirm_password ){
                errors.push('Passwords do not match');
            }
        } 
		
		if(errors.length > 0){
			alert(errors.join('\n'));
			return false; 
    	}

        const form = this;
        const formData = new FormData(form);

        fetch('api/settingsAPI.php?action=updateData',{
            method: 'POST',
            body: formData
            
        })
        .then(results=>results.json())
        .then(data=>{
            if(data.success){
                alert("Update was completed successfully!")
            }else{
                alert(data.message || "An error has occurred!")
            }
        })
        .catch(error => console.error(error));
    });
  
});

