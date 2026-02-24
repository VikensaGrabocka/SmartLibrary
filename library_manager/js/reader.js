document.addEventListener('DOMContentLoaded', function() { 
initialize(); //The content of the page will be loaded after the DOM is fully loaded

const tabs = document.querySelectorAll('nav .side-menu li a'); //Active tab in the sidebar
tabs.forEach(item=> {
	const li = item.parentElement;
	item.addEventListener('click', function () {
		tabs.forEach(i=> {
			i.parentElement.classList.remove('active');
		})
		li.classList.add('active');
	})
});

//Add event listener when the filter buttons are clicked
document.getElementById("completed_btn").addEventListener('click', function(){
		loadRequest('getUserCompletedRequests');
});
document.getElementById("declined_btn").addEventListener('click', function(){
	loadRequest('getUserDeclinedRequests')
});
document.getElementById("confirmed_btn").addEventListener('click', function(){
	loadRequest('getUserConfirmedRequests')
});
document.getElementById("pending_btn").addEventListener('click', function(){
	loadRequest('getUserPendingRequests')
});
document.getElementById("active_btn").addEventListener('click', function(){
	loadRequest('getUserActiveRequests')
});

//Modal when comment is written or updated
const modal = document.getElementById('modalOverlay');
const closeBtn = document.getElementById('closeModalBtn');
const historySection = document.getElementById('history_tb');
historySection.addEventListener('click', function(e){
	if(e.target.closest('.edit_btn')){
		const row = e.target.closest('tr');
		const cells = row.getElementsByTagName('td');
		const request_id = parseInt(cells[0].innerText);
		const title = cells[1].innerText;
		openModal('addComment', title, '', '' , request_id);
	}
});

//The modal will be closed when the close button is clicked
closeBtn.addEventListener('click', () => {
    	modal.classList.add('hidden');
});

//The modal will be closed if it is clicked outside the modal
modal.addEventListener('click', (e) => {
	if (e.target === modal) {
	modal.classList.add('hidden');
	}
});


//Add review or update review 
document.getElementById("reviewForm").addEventListener('submit', function(e){
		e.preventDefault();
		const form = this;
		const inputValues = new FormData(form);

		fetch("api/commentAPI.php",{
				method: "POST",
				body: inputValues
		})
		.then(response => response.json())
		.then(data => {
			if(data.success){
				alert("Operation completed successfully!");	
				modal.classList.add('hidden');
				getReviews();	
			}else{
				alert("Operation failed!");
			}	
		})
    	.catch(error => alert("An error has occurred!"));	
	});

	//Edit button or delete button is clicked
	const reviewSection = document.getElementById('reviews_tb');
	reviewSection.addEventListener('click', function(e){
		if(e.target.closest('.edit_btn')){
			const row = e.target.closest('tr');
			const td = row.getElementsByTagName('td');
			const id = parseInt(td[0].innerText);
			const title = td[1].innerText;
			const review = td[2].innerText;
			const rating = parseInt(td[3].innerText);
			openModal('updateComment', title, review, rating, id);	
		}else if(e.target.closest('.delete_btn')){
			const row = e.target.closest('tr');
			const td = row.getElementsByTagName('td');
			const id = parseInt(td[0].innerText);
			const confirmation = confirm('Are you sure you want to delete this review?');

			if (!confirmation){
				return;
			}
			fetch("api/commentAPI.php?action=readerDeleteComment",{
				 method: 'POST',
				 headers: {
					'Content-Type': 'application/x-www-form-urlencoded'
				 },
				 body: `id=${id}`
			})
			.then(result => result.json())
			.then(data => {
				if(data.success){
					alert('Review deleted successfully!');
					getReviews();
				}
				else{
					alert('Review could not be deleted!');
				}
			}).catch(error => console.error(error));
		}
	});
});



//Function to get the name and the surname of the current reader
function getFullName(){
	const fullname = document.getElementById('fullname');
	fetch('api/settingsAPI.php?action=getLoggedInUserData',{
        method: 'GET'
    })
    .then(results=>results.json())
    .then(data =>{
        fullname.textContent = data.name +" "+ data.surname;
    })
    .catch(error=>console.error(error));
}


//Function to get the id of the current reader
function getID(){
	fetch('api/settingsAPI.php?action=getLoggedInUserID',{
        method: 'GET'
    })
    .then(results=>results.json())
    .then(data => data.id)
    .catch(error=>console.error(error));
}

//Function to get cards information
function getCardInfo(action){
	let h3;
	switch(action){
		case 'getNumActiveBorrowings':
        h3 = document.getElementById('numActiveBorrowings');
		break;
    case 'getNumBorrowedBooks':
        h3 = document.getElementById('numBooksBorrowed');
        break;
    case 'getNextDueDate':
        h3 = document.getElementById('nextDueDate');
        break;
	}
	fetch(`api/loanAPI.php?action=${action}`,{
		  method: 'GET'
	})
	.then(result => result.json())
	.then(data => {	
		h3.textContent = data ?? "N/A";
	})
	.catch(error => console.error(error));
}

//Function that populates one row of the requests table
function populateRequestTable(request , table){
	let tbody;
	let tr = document.createElement('tr');
	
	tr.innerHTML = `<td>${request.id}</td>
							<td>${request.title}</td>
							<td>${request.start_date}</td>
							<td>${request.end_date}</td>
					`
	switch(table){
		case('recent'):
			tbody = document.getElementById('recentTbody');
			tr.innerHTML += `<td>${request.status}</td>`
			break;

		case('history'):
			tbody = document.getElementById('historyTbody');
			tr.innerHTML += `<td>${request.return_date ?? 'N/A'} </td>
							<td>${request.status} </td>
							`;
			if(request.status == 'completed'){
				tr.innerHTML += `<td><button class="edit_btn"><i class="fa-regular fa-pen-to-square"></i></button>` 
			}else{
				tr.innerHTML += "<td> - </td>";
			}
			break;
		default:
			return;
	}
	tbody.appendChild(tr);
}

//Function that loads the request table
function loadRequest(action){
	let tbody;
	let colNum;
	let table;
	if(action === 'getUserRecentRequests' || 
	   action === 'getUserActiveRequests' || 
	   action === 'getUserConfirmedRequests' || 
	   action === 'getUserPendingRequests')
	{
		tbody= document.getElementById('recentTbody');
		colNum = 5;
		table = 'recent';
	}else if(action === 'getUserBorrowingHistory' ||
			action === 'getUserCompletedRequests' ||
			action === 'getUserDeclinedRequests'
	){
		tbody= document.getElementById('historyTbody');
		colNum = 7;
		table = 'history';
	}else{
		return;
	}

	tbody.innerHTML = '';

	fetch(`api/loanAPI.php?action=${action}`)
	.then(response => response.json())
	.then(data => {
		if(data.length === 0){
			const tr = document.createElement('tr');
			tr.innerHTML = `<td colspan = ${colNum}> No results found </td>`
			tbody.appendChild(tr);
		}else{
			data.forEach(request => populateRequestTable(request, table));
		}
	
	})
	.catch(error => console.error(error));	
}

//Function that will be executed when the reader will add or modify a comment 
function openModal(action, title, review = '', rating = '', id=''){
	const modal = document.querySelector('#modalOverlay');
	const Booktitle = modal.querySelector('#modalTitle');
	Booktitle.textContent =  action === 'addComment' ? 'Write Review' : 'Edit ';
	const actionInput = document.getElementById('action');
	actionInput.value = action;

	document.getElementById('title').value = title;
	document.getElementById('review').value = review;
	document.getElementById('rating').value = rating;
	document.getElementById('id').value = id;
	modal.classList.remove('hidden');
}

//Function that loads reviews table
function getReviews(){
	const reviewTbody = document.getElementById('reviewTable') ;
	reviewTbody.innerHTML = '';
	const tr = document.createElement('tr');

	fetch("api/commentAPI.php?action=getUserComments",{
			mthod: 'GET',
		})
	.then(result => result.json())
	.then(data=> {
		if(data.length === 0){
			tr.innerHTML = "<td colspan = 6> No reviews were found</td>";
			reviewTbody.appendChild(tr);
		}else{
			data.forEach(comment=>{
				const row = document.createElement('tr');
				row.innerHTML = `<td>${comment.id}</td>
								 <td>${comment.title}</td>
								 <td>${comment.comment_text}</td>
								 <td>${comment.rating}</td>
								 <td>${comment.comment_date}</td>
								 <td><button class="edit_btn"><i class="fa-regular fa-pen-to-square"></i></button> 
                                    <button class="delete_btn"><i class="fa-regular fa-trash-can"></i></button>
                                 </td>
								 `;
				reviewTbody.appendChild(row);
			})
		}
	}).catch(error => console.error(error));	
}


function initialize(){
	getFullName();
	getCardInfo('getNumActiveBorrowings');
	getCardInfo('getNumBorrowedBooks');
	getCardInfo('getNextDueDate');
	loadRequest('getUserRecentRequests');
	loadRequest('getUserBorrowingHistory');
	getReviews();
}
    
  