
document.addEventListener('DOMContentLoaded', function(){
    loadBooks('getBooks'); //All the books are loaded when the page is loaded

    //The event of searching for a book is handled here
    const search = document.getElementById('submitBtn');
    search.addEventListener('click', function(e){
        const searchTerm = document.getElementById('searchterm').value;
        loadBooks('searchBook', searchTerm);
    })
     
});


//Function that loads the books
function loadBooks(action, searchTerm=""){
	const content = document.getElementById("books");
	content.innerHTML = "";
    fetch(`api/bookAPI.php?action=${action}&search=${encodeURIComponent(searchTerm)}`,{
			method: 'GET',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		})
		.then(response => response.json())
		.then(books => {
			if(books.length === 0){
                content.innerHTML = "<p> No books were found </p>";
                return;
			}else{
				books.forEach(book=> {
                    const div = document.createElement('div');
                    div.classList.add("book-card");
                    div.innerHTML = `<img src="images/books/${book.id}.jpg" onerror="this.onerror=null; this.src='images/books/default.jpg';">
                                      <a href="book.php?id=${book.id}" class="btn">
                                                Learn more
                                      </a>`;
                    content.appendChild(div);                        
			})
        }
		}).catch(err => console.error('Error:', err));
}

