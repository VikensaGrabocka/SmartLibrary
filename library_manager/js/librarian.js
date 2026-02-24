document.addEventListener('DOMContentLoaded', function() {  
	//Active tab in the sidebar 
	const tabs = document.querySelectorAll('nav .side-menu li a');
	tabs.forEach(item=> {
		const li = item.parentElement;
		item.addEventListener('click', function () {
			tabs.forEach(i=> {
				i.parentElement.classList.remove('active');
			})
			li.classList.add('active');
		})
	});

	//Load the content with data
	initialize();

	const modal = document.getElementById('modalOverlay');
	const closeBtn = document.getElementById('closeModalBtn');
	const booksTable = document.getElementById('books_tb');
	
	//Perform actions when an edit or a delete button is clicked
	booksTable.addEventListener('click', function(e){
		if(e.target.closest('.edit_btn')){
			const row = e.target.closest('tr');
			const cells = row.getElementsByTagName('td');
			const id = cells[0].innerText;
			const title = cells[1].innerText;
			const author = cells[2].innerText;
			const pubDate = cells[3].innerText;
			const isbn = cells[4].innerText;
			const category = cells[5].innerText;
			const description = cells[6].innerText;
			const copies = cells[7].innerText;

			modal.querySelector('#modalTitle').textContent = 'Edit Book';
			document.getElementById('action').value = "updateBook";
			document.getElementById('id').value = id;
			document.getElementById('title').value = title;
			document.getElementById('author').value = author;
			document.getElementById('pub_date').value = pubDate;
			document.getElementById('isbn').value = isbn;
			document.getElementById('category').value = category;
			document.getElementById('description').value = description;
			document.getElementById('copies').value = copies;
			modal.classList.remove('hidden');	
		} else if(e.target.closest('.delete_btn')){

			const row = e.target.closest('tr');
			const cells = row.getElementsByTagName('td');
			const id = cells[0].innerText;
			const confirmed = confirm("Are you sure you want to delete this book?");

			if (!confirmed){
				return;
			}
		
			fetch("api/bookAPI.php?action=deleteBook", {
			method: "POST",
			headers: {
				"Content-Type": "application/x-www-form-urlencoded"
			},
			body: `id=${id}`
			})
			.then(response => response.json())
			.then(data => {
				if(data.success){
					alert("Operation completed successfully!");
					loadBooksTable('getBooks');
				}else{
					alert(data.error);
				}
			})
    		.catch(error => alert("An error has occurred!"));	
		}
	});

	closeBtn.addEventListener('click', () => {
    	modal.classList.add('hidden');
  	});

  	modal.addEventListener('click', (e) => {
		if (e.target === modal) {
		modal.classList.add('hidden');
		}
  	});
	
	//Open the modal when the Add Book button is clicked
	document.getElementById('addBook_btn').addEventListener('click', openAddBookModal);
	
	//Update or add a new book
	document.getElementById("bookForm").addEventListener('submit', function(e){
		//Input Validation before submission
		inputValidation(e);
		const form = this;
		const inputValues = new FormData(form);
		
		fetch("api/bookAPI.php",{
				method: "POST",
				body: inputValues
		})
		.then(response => response.json())
		.then(data => {
			if(data.success){
				alert("Operation completed successfully!");		
			}else{
				alert("The operation failed");
			}	
		})
    	.catch(error => alert("An error has occurred! This ISBN already exists!"));	
	});


	//View deleted books when View deleted books button is clicked
	const viewDeletedBookBtn = document.querySelector("#deletedBookbtn");
	viewDeletedBookBtn.addEventListener('click', function(){
		loadBooksTable("getDeletedBooks");
	});
	
		
	//Search readers
	document.getElementById('searchReader').addEventListener('submit', function(e) {
		e.preventDefault();
		const search = document.getElementById('searchValue').value;
		loadReadersTable('searchReader', search);
	})


	//Search books
	document.getElementById('searchBooks').addEventListener('submit', function(e) {
		e.preventDefault();
		const search = document.getElementById('queryBooks').value;
		loadBooksTable('searchBook', search);	
	});

	//Filter requests by status
	document.getElementById("active_filter").addEventListener("click", () => loadRequests("getActiveRequests"));
	document.getElementById("completed_filter").addEventListener("click", () => loadRequests("getCompletedRequests"));
	document.getElementById("pending_filter").addEventListener("click", () => loadRequests("getPendingRequests"));
	document.getElementById("declined_filter").addEventListener("click", () => loadRequests("getDeclinedRequests"));
	document.getElementById("confirmed_filter").addEventListener("click", () => loadRequests("getConfirmedRequests"));

	
	//Update the status of the request
	document.addEventListener('click', function(e){
		if(e.target.closest ('.lend_btn')){
			const tr = e.target.closest("tr");
    		const id = tr.querySelector("td").innerText; 
			updateStatus(id, 'active');
		}else if(e.target.closest ('.return_btn')){
			const tr = e.target.closest("tr");
    		const id = tr.querySelector("td").innerText; 
			updateStatus(id, 'completed');
		}else if(e.target.closest ('.confirmAction')){
			const tr = e.target.closest("tr");
    		const id = tr.querySelector("td").innerText; 
			updateStatus(id, 'confirmed');
		}else if(e.target.closest ('.declineAction')){
			const tr = e.target.closest("tr");
    		const id = tr.querySelector("td").innerText; 
			updateStatus(id, 'declined');
		}
	});

 	//Delete comments
	const commentsTable = document.getElementById('commentsTable');
	commentsTable.addEventListener('click',function(e){
		if(e.target.closest('.delete_btn')){
			const row = e.target.closest('tr');
			const cells = row.getElementsByTagName('td');
			const id = cells[0].innerText;
			const confirmed = confirm('Are you sure you want to delete this comment?');
			if(!confirmed){
				return;
			}
			fetch('api/commentAPI.php?action=deleteComment',{
				method: 'POST',
				headers: { 
					"Content-Type": "application/x-www-form-urlencoded"
				},
			body: `id=${id}`
			}).then(result => result.json())
			.then(data =>{
				if (data.success){
					alert("The comment was deleted successfully");
					loadComments();

				}else{
					alert("The comment could not be deleted.");
				}
			}).catch(error => alert("An error has occurred!"))
		}
	});
});



//Function that performs input validation
function inputValidation(e){
		const id = document.getElementById('id').value.trim();
		const title = document.getElementById('title').value.trim();
		const author = document.getElementById('author').value.trim();
		const pubDate = document.getElementById('pub_date').value;
		const isbn = document.getElementById('isbn').value.trim();
		const category = document.getElementById('category').value.trim();
		const description = document.getElementById('description').value.trim();
		const copies = parseInt(document.getElementById('copies').value);

		let errors = [];

		if(!title) errors.push('Title is a required field!');
		if(!author) errors.push('Author is a required field!');
		if(!category) errors.push('Category is a required field!');
		if(!description) errors.push('Description is a required field!');

		if (!pubDate || new Date(pubDate) > new Date()) errors.push('Invalid published date.');
    	if (!copies || copies < 1) errors.push('Number of copies must be at least 1.');

		if(errors.length > 0){
			alert(errors.join('\n'));
			return false; 
    	}
    return true;
}


//Function that will be executed when the Add Book is clicked 
function openAddBookModal(){
	const modal = document.querySelector('#modalOverlay');
	const title = modal.querySelector('#modalTitle');
	title.textContent = 'Add Book';

	document.getElementById('id').value = "";
	document.getElementById('action').value = "addBook";
	document.getElementById('title').value = "";
	document.getElementById('author').value = "";
	document.getElementById('pub_date').value = "";
	document.getElementById('isbn').value = "";
	document.getElementById('category').value = "";
	document.getElementById('description').value = "";
	document.getElementById('copies').value = "";
	modal.classList.remove('hidden');
}


//Function to fetch requests
function loadRequests(action) {
	let tbody = document.getElementById("requestsTbody");
	let table = "requestsTbody";
	
	var numCols = 10;
	switch(action){
    	case 'getTodaysReturns':
			tbody = document.getElementById("todaysReturns");
			table = "todaysReturns";
			numCols = 8;
        	break;

		case 'getTodaysBorrowings':
			tbody = document.getElementById("todaysBorrowings");
			table = "todaysBorrowings";
			numCols = 8;
			break;

		case 'getOverdueBorrowings':
			tbody = document.getElementById("overdueBorrowings");
			table = "overdueBorrowings";
			numCols = 7;
			break;

	}
    fetch(`api/loanAPI.php?action=${action}`)
        .then(res => res.json())
        .then(requests => {
            tbody.innerHTML = "";

            if(requests.length === 0){
                tbody.innerHTML = `<tr><td colspan=${numCols}>No results were found</td></tr>`;
                return;
            }

            requests.forEach(request => populateTable(request, table));
        })
        .catch(err => console.error(err));
}



//Function that displays the number of pending requests
function getNumberOfPendingRequests(){
	const h3 = document.getElementById('numPendingRequests');
	fetch("api/loanAPI.php?action=getNumPendingRequests")
        .then(response => response.json())
        .then(number => h3.textContent = number)
        .catch(err => console.error(err));
}
		

//Function that changes the status of the request
function updateStatus(id, status){
	fetch('api/loanAPI.php', {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `id=${id}&status=${status}&action=updateStatus`
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
           alert("Update successful!");
		   loadRequests('getTodaysReturns');
		   loadRequests('getTodaysBorrowings');
		   loadRequests('getOverdueBorrowings');
		   loadRequests('getLoans');  
		   getNumberOfPendingRequests() 
        } else {
            alert("Failed to update status");
        }
    })
    .catch(err => console.error(err));
}
	

//Function that populates one row of the requests table
function populateTable(request, tableName){
    const tr = document.createElement("tr");
    
    tr.innerHTML = `
        <td>${request.id}</td>
        <td>${request.full_name}</td>
        <td>${request.phone}</td>
        <td>${request.email}</td>
        <td>${request.title}</td>
        <td>${request.start_date}</td>
        <td>${request.end_date}</td>
    `;

    if(tableName === "requestsTbody"){
        const returnDate = request.return_date || '-';
        const status = request.status;
        let actions = '';

        if(status === "active") actions = '<button class="status completed return_btn">Return Book</button>';
        else if(status === "pending") actions = '<button class="status confirmed confirmAction">Confirm</button><button class="status decline declineAction">Decline</button>';
		else if(status === "confirmed") actions = '<button class="status decline declineAction">Decline</button>';
        else actions = '-';

        tr.innerHTML += `
            <td>${returnDate}</td>
            <td>${status}</td>
            <td>${actions}</td>
        `;
    }
    else if(tableName === "todaysReturns"){
        tr.innerHTML += `<td><button class="return_btn">Return Book</button></td>`;
    }
    else if(tableName === "todaysBorrowings"){
        tr.innerHTML += `<td><button class="lend_btn">Lend Book</button></td>`;
    }
    document.getElementById(tableName).appendChild(tr);

}


//Function that populates the readers table
function populateReadersTable(reader){
	const table = document.getElementById("readersContent");
	const tr = document.createElement("tr");
	tr.innerHTML = `
                    <td>${reader.id}</td>
                    <td>${reader.name} ${reader.surname}</td>
					<td>${reader.phone}</td>
					<td>${reader.birth_date}</td>
					<td>${reader.email}</td>
					<td>${reader.street},${reader.city}</td>
					<td>${reader.joined_date}</td>
                    `
    table.appendChild(tr);
}

//Function that loads readers table
function loadReadersTable(action, searchTerm=""){
	tbody = document.getElementById("readersContent");
	fetch(`api/readerAPI.php?action=${action}&search=${encodeURIComponent(searchTerm)}`,{
			method: 'GET',
		})
		.then(response => response.json())
		.then(readers => {
			if(readers.length === 0){
				tbody.innerHTML = `<tr><td colspan=7>No results were found</td></tr>`;
                return;
			}else{
				tbody.innerHTML = "";
				readers.forEach(reader=> populateReadersTable(reader));
			}
		})
		.catch(err => console.error('Error:', err));
}


//Function that returns the number of readers
function getNumReaders(){
	h3 = document.getElementById("readersNum");
	fetch("api/readerAPI.php?action=getNumReaders",{
			method: 'GET',
		})
		.then(response => response.json())
		.then(num => {
			h3.textContent = num;
		})
		.catch(err => console.error('Error:', err));
}
		

//Function that populates books table
function populateBooksTable(book, action){
	const table = document.getElementById("booksContent");
	const tr = document.createElement("tr");
	tr.innerHTML = `
                    <td>${book.id}</td>
                    <td>${book.title}</td>
					<td>${book.author}</td>
					<td>${book.published_date}</td>
					<td>${book.isbn}</td>
					<td>${book.category}</td>
					<td>${book.description}</td>
					<td>${book.number_of_copies}</td>
					
					`
	const td = document.createElement("td");				
	if(action === "getBooks" || action === "searchBook"){
		td.innerHTML = `<button class="edit_btn"><i class="fa-regular fa-pen-to-square"></i></button> 
                    	<button class="delete_btn"><i class="fa-regular fa-trash-can"></i></button>
                    	`;	
	}else{
		td.innerHTML = "-";
	}
	tr.appendChild(td);
    table.appendChild(tr);
}

//Function that loads the books table
function loadBooksTable(action, searchTerm=""){
	tbody = document.getElementById("booksContent");
	fetch(`api/bookAPI.php?action=${action}&search=${encodeURIComponent(searchTerm)}`,{
			method: 'GET',
		})
		.then(response => response.json())
		.then(books => {
			if(books.length === 0){
				tbody.innerHTML = `<tr><td colspan=9>No results were found</td></tr>`;
                return;
			}else{
				tbody.innerHTML = "";
				books.forEach(book=> populateBooksTable(book, action));
			}
		})
		.catch(err => console.error('Error:', err));
}

//Function to get the number of available books
function getNumAvailableBooks(){
	const h3 = document.getElementById("availableBooksNum");
	fetch("api/bookAPI.php?action=getNumAvailableBooks",{
			method: 'GET',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		})
		.then(response => response.json())
		.then(num => {
			h3.textContent = num;
		})
		.catch(err => console.error('Error:', err));
}

//Function to get the number of borrowed books
function getNumBorrowedBooks(){
	const h3 = document.getElementById("borrowedBooksNum");
	fetch("api/bookAPI.php?action=getNumBorrowedBooks",{
			method: 'GET',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		})
		.then(response => response.json())
		.then(num => {
			h3.textContent = num;
		})
		.catch(err => console.error('Error:', err));
}

//Function that loads all the comments
function loadComments(){
	const tbody = document.getElementById('commentsBody');
	tbody.innerHTML = '';
	
	fetch('api/commentAPI.php?action=getComments',{
		method: 'GET',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
	})
	.then(result => result.json())
	.then(comments => {
		if(comments.length > 0){

			comments.forEach(comment => {
				const tr = document.createElement('tr');
				tr.innerHTML = `<td>${comment.id}</td>
								<td>${comment.title}</td>
								<td>${comment.name} ${comment.surname}</td>
								<td>${comment.comment_text}</td>
								<td>${comment.comment_date}</td>
								<td>${comment.rating}</td>
                                <td>
                                    <button class="delete_btn"><i class="fa-regular fa-trash-can"></i></button>
                                </td>
                         		`;
				tbody.appendChild(tr);
			})
			
		}else{
			const tr = document.createElement('tr');
			tr.innerHTML =  "<td colspan = 7>No comments found</td>";
			tbody.appendChild(tr);
		}
		
	}).catch(err => console.error('Error:', err));
}
	
//Function to initialize the content after DOM is loaded
function initialize(){
	getNumBorrowedBooks();
	getNumAvailableBooks();
	getNumberOfPendingRequests()
	getNumReaders()

	loadRequests('getTodaysReturns');
	loadRequests('getTodaysBorrowings');
	loadRequests('getOverdueBorrowings');
	loadRequests('getLoans'); 
	loadReadersTable('getReaders');
	loadBooksTable('getBooks');
	loadComments();	
}









		

		

