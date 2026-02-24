 
 document.addEventListener('DOMContentLoaded', function(){
  const modal = document.getElementById('modalOverlay');
  const openBtn = document.getElementById('requestBtn');
  const closeBtn = document.getElementById('closeModalBtn');

  openBtn.addEventListener('click', () => {
    //If the user is logged in, the modal to perform the request will be opened when the user clicks the button
    if(window.isLoggedIn){
      document.getElementById('title').value = window.bookTitle;
      modal.classList.remove('hidden');
    }
    else{ //If the user is not logged in, the URL of the current page will be saved and the user will be redirected to the login page 
      alert("You must be logged in to request a book!");
      fetch('api/set_redirect.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `redirectURL=${encodeURIComponent(window.location.href)}`
        }).then(() => {
            window.location.href = 'login.php';
        });
    } 
  });

  //The modal will be closed if the close button is clicked or if the user clicks outside the modal
  closeBtn.addEventListener('click', () => {
    modal.classList.add('hidden');
  });
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.classList.add('hidden');
    }
  });

  //The action of submitting the form that requests a book is handled here
  const form = document.getElementById("requestBookForm");
  form.addEventListener('submit', function(e){
    const requestBookData = new FormData(form);
    e.preventDefault();
    fetch('api/loanAPI.php?action=insertRequest',{
          method : 'POST',
          body: requestBookData
    })
    .then(result=>result.json())
    .then(data => {
      const section = document.getElementById('modalElement');
      if(data.success){
        section.innerHTML = '';
        section.innerHTML = `<div id = "messageDisplay">
                              <i class="fa-regular fa-circle-check" id="correct"></i>
                              <div>
                                <p class = "msg">Your request is recorded! The librarian will contact you to confirm the request.</p>
                                <p class="msg">You can check the status of the request on your <a href="reader.php">dashboard</a></p>
                                <p class ="msg">Thank you!</p>
                              </div>
                              </div>
                             `;                       
      }else{
           section.innerHTML = `<div id = "messageDisplay">
                                  <div>
                                    <i class="fa-solid fa-circle-xmark" id="wrong"></i>
                                    <p class ="msg">${data.error}</p>
                                    <p class ="msg">Thank you for your understanding!</p>
                                  </div>
                                </div>`;
      }
    }).catch(error => console.error(error));
  });
})