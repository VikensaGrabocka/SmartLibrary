CREATE DATABASE IF NOT EXISTS library_manager;
USE library_manager;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    published_date DATE,
    isbn VARCHAR(20) UNIQUE,
    category VARCHAR(100) NOT NULL,
    description TEXT NOT NULL, 
    number_of_copies INT DEFAULT 1,
    is_deleted TINYINT(1) NOT NULL DEFAULT 0 
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    surname VARCHAR(255) NOT NULL,
    role ENUM('librarian', 'member') DEFAULT 'member',
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    birth_date DATE,
    phone VARCHAR(20),
    street VARCHAR(255),
    city VARCHAR(100),
    email VARCHAR(255) UNIQUE NOT NULL,
    joined_date DATE DEFAULT (CURRENT_DATE)
);

CREATE TABLE IF NOT EXISTS loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    return_date DATE,
    status ENUM('pending', 'confirmed', 'active', 'completed', 'declined') DEFAULT 'pending',
    FOREIGN KEY (book_id) REFERENCES books(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    comment_text TEXT NOT NULL,
    comment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    FOREIGN KEY (book_id) REFERENCES books(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);



-- Populate the tables

-- Books table
INSERT INTO books (title, author, published_date, isbn, category, description, number_of_copies) VALUES
('Pollyanna', 'Eleanor H. Porter', '1913-01-01', '9780486291895', 'Fiction',
'Pollyanna Whittier is an orphan who comes to live with her stern aunt in a small town. She has a philosophy of finding something to be glad about in every situation, which gradually transforms the lives of those around her through optimism and kindness.', 5),

('The Brothers Karamazov', 'Fyodor Dostoevsky', '1880-01-01', '9780374528379', 'Classic Literature',
'A profound philosophical novel exploring faith, doubt, free will, and morality. The story follows the troubled Karamazov family, especially the three brothers, Dmitri, Ivan, and Alyosha, as they grapple with love, betrayal, and the murder of their father.', 3),

('The Other Woman', 'Daniel Silva', '2018-07-17', '9780062834843', 'Thriller',
'Gabriel Allon, Israeli intelligence operative and art restorer, is tasked with tracking down a lethal spy known as the Other Woman. The story unfolds with international intrigue, high-stakes espionage, and Allons signature mix of cunning, danger, and intelligence.', 6),

('Maid', 'Nita Prose', '2022-02-01', '9780593319109', 'Mystery',
'This mystery novel centers on Molly Gray, a socially awkward maid at the Regency Grand Hotel who discovers a wealthy guest dead in his room. As she becomes a prime suspect, Molly must navigate hotel staff politics, her own peculiar social skills, and a criminal investigation, revealing secrets and unraveling a compelling whodunit.', 4),

('The Black Widow', 'Daniel Silva', '2016-07-19', '9780062320226', 'Thriller',
'Gabriel Allon faces a deadly new enemy, a former Russian assassin, in a tense tale of espionage, revenge, and the morally complex world of international intelligence.', 5),

('House of Spies', 'Daniel Silva', '2017-07-18', '9780062320219', 'Thriller',
'Allon must confront a network of terrorists and uncover a high-level conspiracy in a suspenseful narrative filled with secret operations, betrayals, and global stakes.', 6),

('The English Girl', 'Daniel Silva', '2008-07-01', '9780061542283', 'Thriller',
'Gabriel Allon is drawn into a case involving a kidnapped British politician and a beautiful spy, navigating deception, international politics, and deadly confrontations.', 5),

('The Heist', 'Daniel Silva', '2014-07-29', '9780062083743', 'Thriller',
'A stolen painting leads Gabriel Allon into a deadly plot with political and financial implications, combining art, history, and intelligence work into a thrilling story.', 5),

('The Great Gatsby', 'F. Scott Fitzgerald', '1925-04-10', '9780743273565', 'Fiction',
'A novel set in the Roaring Twenties, telling the story of Jay Gatsby, a wealthy man whose extravagant lifestyle masks his obsession with Daisy Buchanan and the illusions of the American Dream.', 5),

('To Kill a Mockingbird', 'Harper Lee', '1960-07-11', '9780061120084', 'Fiction',
'Set in the racially segregated Deep South, this novel follows Scout Finch and her brother Jem as they witness their father Atticus Finch defend an innocent man falsely accused of rape, exploring themes of justice, morality, and empathy.', 4),

('1984', 'George Orwell', '1949-06-08', '9780451524935', 'Dystopian',
'A chilling dystopian tale where Winston Smith navigates a totalitarian regime that monitors thought and speech, depicting the dangers of mass surveillance, propaganda, and loss of individuality.', 6),

('Pride and Prejudice', 'Jane Austen', '1813-01-28', '9780141439518', 'Romance',
'A classic story of love, societal expectations, and misunderstandings, following Elizabeth Bennet as she navigates family pressures, pride, and the charming Mr Darcy.', 3),

('The Lord of the Rings: The Return of the King', 'J.R.R. Tolkien', '1955-10-20', '9780547928197', 'Fantasy',
'The epic conclusion of the quest to destroy the One Ring, culminating in the defeat of Sauron and the return of peace to Middle-earth.', 8),

('Moby-Dick', 'Herman Melville', '1851-10-18', '9781503280786', 'Adventure',
'Captain Ahab is obsessed with hunting Moby Dick, a giant white whale, leading his crew on a dangerous voyage filled with philosophical reflections and themes of revenge and fate.', 4),

('War and Peace', 'Leo Tolstoy', '1869-01-01', '9780199232765', 'Historical',
'A sprawling epic following the lives of Russian aristocrats during the Napoleonic Wars, exploring love, war, family, and history.', 3),

('Crime and Punishment', 'Fyodor Dostoevsky', '1866-01-01', '9780140449136', 'Philosophical',
'Raskolnikov plans and executes a murder, grappling with guilt, morality, and redemption in this profound psychological novel.', 4),

('The Odyssey', 'Homer', NULL, '9780140268867', 'Epic',
'The epic journey of Odysseus returning home from the Trojan War, facing mythical creatures, gods, and countless trials.', 6),

('The Iliad', 'Homer', NULL, '9780140275360', 'Epic',
'An epic poem chronicling the final weeks of the Trojan War, focusing on heroism, wrath, and the human cost of conflict.', 6),

('Jane Eyre', 'Charlotte Bronte', '1847-10-16', '9780141441146', 'Romance', 'Jane Eyre overcomes hardship and oppression as an orphan, navigating love, morality, and independence while working at Thornfield Hall and forming a complicated relationship with Mr. Rochester.', 5),
('Wuthering Heights', 'Emily Bronte', '1847-12-01', '9780141439556', 'Romance', 'The intense, tragic love story of Catherine Earnshaw and Heathcliff, exploring obsession, revenge, and the destructive power of passion across generations on the Yorkshire moors.', 4),
('Anna Karenina', 'Leo Tolstoy', '1878-01-01', '9780140449174', 'Romance', 'A story of love, infidelity, and societal pressures in 19th-century Russia, following Anna Karenina as she struggles between her desires and the rigid norms of her world.', 3),
('Brave New World', 'Aldous Huxley', '1932-01-01', '9780060850524', 'Dystopian', 'A futuristic society where people are genetically engineered and conditioned for their roles, and individuality is suppressed, as the novel explores technology, control, and the cost of a “perfect” society.', 6),
('Fahrenheit 451', 'Ray Bradbury', '1953-10-19', '9781451673319', 'Dystopian', 'In a society where books are outlawed and “firemen” burn any that are found, Guy Montag begins to question authority, knowledge, and conformity, igniting a personal rebellion.', 5),
('Animal Farm', 'George Orwell', '1945-08-17', '9780451526342', 'Political Satire', 'A satirical allegory of totalitarianism, depicting farm animals who overthrow humans but fall into dictatorship under Napoleon, critiquing power, corruption, and political manipulation.', 7),
('The Alchemist', 'Paulo Coelho', '1988-01-01', '9780061122415', 'Fiction', 'A shepherd named Santiago follows his dreams across the desert in search of treasure, learning about the importance of following one’s personal legend, destiny, and the interconnectedness of life.', 8),
('Les Misérables', 'Victor Hugo', '1862-01-01', '9780451419439', 'Historical', 'The epic tale of Jean Valjean, a man imprisoned for stealing bread, as he seeks redemption and navigates love, revolution, and social injustice in 19th-century France.', 3),
('The Count of Monte Cristo', 'Alexandre Dumas', '1844-01-01', '9780140449266', 'Adventure', 'Edmond Dantès is falsely imprisoned, escapes, and discovers a hidden treasure, leading to a calculated revenge against those who betrayed him, with themes of justice, fate, and forgiveness.', 4),
('Don Quixote', 'Miguel de Cervantes', '1605-01-16', '9780060934347', 'Adventure', 'The adventures of an aging nobleman who imagines himself a knight-errant, accompanied by his loyal squire Sancho Panza, exploring reality versus illusion, idealism, and human folly.', 3),
('Frankenstein', 'Mary Shelley', '1818-01-01', '9780141439471', 'Horror', 'Victor Frankenstein creates a sentient creature from dead matter, but fails to nurture it, leading to tragedy, ethical dilemmas, and profound questions about humanity, responsibility, and isolation.', 5),
('Dracula', 'Bram Stoker', '1897-05-26', '9780141439846', 'Horror', 'The iconic tale of Count Dracula coming to England to spread terror, blending romance, fear, and the supernatural, as a group of people attempt to stop him.', 4),
('The Shining', 'Stephen King', '1977-01-28', '9780307743657', 'Horror', 'Jack Torrance becomes caretaker of the haunted Overlook Hotel, descending into madness while his family faces terrifying supernatural forces.', 6),
('It', 'Stephen King', '1986-09-15', '9781501142970', 'Horror', 'Seven children confront a shape-shifting evil clown called Pennywise in their town, facing fears, trauma, and the bonds of friendship.', 5),
('Twilight', 'Stephenie Meyer', '2005-10-05', '9780316015844', 'Romance', 'A teenage girl, Bella Swan, falls in love with Edward Cullen, a vampire, exploring forbidden love, supernatural danger, and self-discovery.', 6),
('New Moon', 'Stephenie Meyer', '2006-09-06', '9780316160193', 'Romance', 'The second installment of the Twilight saga, Bella deals with heartbreak and separation from Edward while encountering new dangers and relationships.', 5),
('Eclipse', 'Stephenie Meyer', '2007-08-07', '9780316160209', 'Romance', 'Bella is torn between her love for Edward and friendship with Jacob, as vampires and werewolves confront external threats, testing loyalty, love, and courage.', 5),
('Breaking Dawn', 'Stephenie Meyer', '2008-08-02', '9780316067929', 'Romance', 'The final book in the Twilight series, exploring marriage, pregnancy, and the supernatural conflicts that challenge Bella and Edward, culminating in resolution and family growth.', 6);



-- Populate the users table
INSERT INTO users (name, surname, role, username, password, birth_date, phone, street, city, email) VALUES
('Alice', 'Johnson', 'librarian', 'alicej', '$2y$10$F4hScroD00BB/DoTNEHAwuW2F8CDVXJdUPN/sZwd9mTRxjqwVXsoq', '1985-03-12', '555-1234', '123 Maple Street', 'New York', 'alice.johnson@smartlibrary.com'),
('Bob', 'Smith', 'member', 'bobsmith', '$2y$10$2XmRu3n/qGRClVXYqXYWq.6ZnkoDs3p5IH2Kkeh3icdJnnM.0p2Ei', '1990-07-21', '555-5678', '456 Oak Ave', 'Los Angeles', 'bob.smith@gmail.com'),
('Carol', 'Williams', 'member', 'carolw', '$2y$10$dbgUqnCEBpIFhElnmEAme.EF1m8upPc8vAuDgMo6PNW39yzILBp1K', '1992-11-05', '555-8765', '789 Pine Street', 'Chicago', 'carol.williams@gmail.com'),
('David', 'Brown', 'member', 'davidb', '$2y$10$2pwrmE5mC3hrcACRD1xya.bEN/TWJ6P6AIb9D5ajnqj.OTvXp0fO6', '1980-01-30', '555-4321', '321 Cedar', 'Houston', 'david.brown@gmail.com'),
('Emma', 'Davis', 'member', 'emmad', '$2y$10$Tm7yLjrb.imFtJbVGynyS.4NS2DbYmjdDhBi5OHWEGfaIq0fElxgC', '1995-06-15', '555-3456', '654 Birch Street', 'Phoenix', 'emma.davis@gmail.com'),
('Frank', 'Miller', 'member', 'frankm', '$2y$10$t9s.L4kmta4hZ1dn4NuwH.b6j1BcuRUP997PG.3xeh1rmGi0HChBW', '1988-09-22', '555-9876', '987 Spruce Ave', 'Philadelphia', 'frank.miller@gmail.com'),
('Grace', 'Wilson', 'member', 'gracew', '$2y$10$/TRX/u2WLgxBtNfr5ntwx.jkMjrK6PByf3bblFdNXgFmkJNo5lOlu', '1993-02-14', '555-2468', '159 Elm St', 'San Antonio', 'grace.wilson@gmail.com'),
('Henry', 'Moore', 'member', 'henrym', '$2y$10$2QXrHsSqX8Z3OqWbYV8FOeWYac.gPCNDnaPp1G4M3jWH2hcMqlbe2', '2005-12-05', '555-1357', '753 Willow Rd', 'San Diego', 'henry.moore@gmail.com'),
('Isabel', 'Taylor', 'member', 'isabelt', '$2y$10$RxKu.kwQSoGIHPVfpUdFa.LT02bmD3l5Lyl5kySoQN9F/DUOXs0EG', '2000-08-19', '555-8642', '258 Cherry Ln', 'Dallas', 'isabel.taylor@gmail.com'),
('Jack', 'Anderson', 'member', 'jacka', '$2y$10$s1AIa9gnjk5Ulsn2jVsSlutKsEdoQZCKZgFvnOql1ZL2Rq3HioxX.', '2004-05-09', '555-9753', '357 Walnut Steet', 'San Jose', 'jack.anderson@gmail.com');

-- Populate the loans table
INSERT INTO loans (user_id,book_id, start_date, end_date, status) VALUES
(2, 3, '2025-11-30', '2025-12-5', 'declined'),
(3, 4, '2026-01-02', '2026-01-05', 'declined'),
(9, 5, '2026-01-01', '2026-01-07', 'declined'),
(2, 6, '2026-02-10', '2026-02-20', 'pending'),
(2, 10, '2026-02-20', '2026-02-27', 'pending'),
(3, 7, '2026-03-10', '2026-03-20', 'pending'),
(4, 8, '2026-02-16', '2026-02-22', 'pending'),
(5, 9, '2026-02-18', '2026-02-27', 'pending'),
(6, 10, '2026-03-01', '2026-03-10', 'pending'),
(7, 11, '2026-03-06', '2026-02-17', 'pending'),
(8, 12, '2026-03-15', '2026-03-20', 'pending'),
(10, 14, '2026-03-05', '2026-03-11', 'pending'),
(2, 15, '2026-01-25', '2026-02-12', 'active'),
(5, 16, '2026-01-25', '2026-02-10', 'active'),
(8, 20, '2026-01-26', '2026-02-03', 'active'),
(10, 26, '2026-01-25', '2026-02-15', 'active'),
(2, 25, '2026-02-10', '2026-02-18', 'confirmed'),
(8, 30, '2026-02-20', '2026-02-27', 'confirmed'),
(9, 31, '2026-03-20', '2026-03-27', 'confirmed'),
(6, 1, '2026-02-12', '2026-02-20', 'confirmed'),
(5, 8, '2026-02-01', '2026-02-12', 'active'); 

INSERT INTO loans (user_id,book_id, start_date, end_date, return_date, status) VALUES
(2, 33, '2025-11-25', '2025-11-30', '2025-11-30' ,'completed'),
(8, 18, '2025-11-10', '2025-11-18', '2025-11-18', 'completed'),
(2, 1, '2025-11-25', '2025-11-30', '2025-11-30','completed'),
(2, 26, '2026-01-10', '2026-01-15', '2026-01-15','completed'),
(3, 2, '2026-01-11', '2026-01-20', '2026-01-20','completed');

INSERT INTO comments (user_id, book_id, comment_text, rating) VALUES
(2, 33, 'An absolute masterpiece! The characters feel so real, and the story kept me hooked from beginning to end.', 5),
(2, 1, 'Pollyanna is such a heartwarming story! I loved how her optimism brightened the lives of everyone around her. It is a timeless classic that reminds you to find joy in the little things, even in difficult situations.', 5),
(2, 26, 'A powerful story of love, justice, and redemption. Some parts are long, but the characters and emotions are unforgettable.', 5),
(8, 18, 'A timeless epic of heroism and tragedy. The battles are intense, and the characters are vividly portrayed.', 5),
(3, 2, 'A profound exploration of faith, morality, and family. The characters are complex and thought-provoking.', 5);