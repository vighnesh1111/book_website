-- Database setup for the Online Book Store.
-- Load with:  mysql -u root < schema.sql
-- Prices and descriptions are placeholders: edit them as you like.
-- WARNING: this recreates both tables, so existing orders are deleted.

CREATE DATABASE IF NOT EXISTS obsw CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE obsw;

DROP TABLE IF EXISTS obsw;
CREATE TABLE obsw (
  num      INT PRIMARY KEY,
  book     VARCHAR(255) NOT NULL,
  author   VARCHAR(255) NOT NULL,
  category VARCHAR(100) NOT NULL,
  descript TEXT,
  price    INT NOT NULL,          -- rupees
  img      VARCHAR(255)
);

DROP TABLE IF EXISTS ordered;
CREATE TABLE ordered (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  fname      VARCHAR(100) NOT NULL,
  lname      VARCHAR(100) NOT NULL,
  code       INT NOT NULL,        -- obsw.num of the book ordered
  bname      VARCHAR(255) NOT NULL,
  qty        INT NOT NULL DEFAULT 1,
  price      INT NOT NULL,        -- total paid, in rupees
  phone      VARCHAR(20) NOT NULL,
  address    TEXT NOT NULL,
  email      VARCHAR(255) NOT NULL,
  status     VARCHAR(30) NOT NULL DEFAULT 'Order placed',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (phone)
);

INSERT INTO obsw (num, book, author, category, descript, price, img) VALUES
 (1,  'The Diary of a Young Girl', 'Anne Frank', 'Autobiography', 'The wartime diary of Anne Frank, written while her family hid from the Nazis in a secret annexe in Amsterdam. Honest, funny and heartbreaking, it remains one of the most widely read books in the world.', 199, 'img/book2.jpg'),
 (2,  'The Golden Years', 'Ruskin Bond', 'Autobiography', 'Ruskin Bond reflects on the many joys of living a good, long life: friendships, small pleasures, the hills he loves and the stories that kept him company along the way.', 249, 'img/book4.jpg'),
 (3,  'Wings of Fire', 'A. P. J. Abdul Kalam', 'Autobiography', 'The autobiography of Dr. A. P. J. Abdul Kalam, from his childhood in Rameswaram to leading India''s space and missile programmes. A story of hard work, mentors and quiet determination.', 299, 'img/book3.jpg'),
 (4,  'Dune', 'Frank Herbert', 'Science Fiction', 'On the desert planet Arrakis, the only source of the most valuable substance in the universe, young Paul Atreides is caught in a war of noble houses, prophecy and survival.', 499, 'img/book5.jpg'),
 (5,  'The Martian', 'Andy Weir', 'Science Fiction', 'Stranded alone on Mars after his crew leaves him for dead, astronaut Mark Watney has to science his way to survival with limited food, a broken habitat and a lot of duct tape.', 399, 'img/book7.jpg'),
 (6,  'Nineteen Eighty-Four', 'George Orwell', 'Science Fiction', 'Winston Smith works rewriting history for a totalitarian state that watches everything. Orwell''s chilling portrait of surveillance and control feels as sharp as ever.', 299, 'img/book6.jpg'),
 (7,  'Treasure Island', 'Robert Louis Stevenson', 'Adventure', 'Young Jim Hawkins finds a treasure map and sets sail with a crew that includes the charming and dangerous Long John Silver. The pirate story that started them all.', 199, 'img/book8.jpg'),
 (8,  'Moby-Dick', 'Herman Melville', 'Adventure', 'Captain Ahab drives the crew of the Pequod across the oceans in his obsessive hunt for the great white whale that took his leg.', 349, 'img/book9.jpg'),
 (9,  'Into the Wild', 'Jon Krakauer', 'Adventure', 'The true story of Christopher McCandless, who gave away his savings and walked alone into the Alaskan wilderness, and what happened to him there.', 299, 'img/book10.jpg'),
 (10, 'Ghost Story', 'Peter Straub', 'Horror Fiction', 'Four elderly men who share a terrible secret from their youth begin to have the same nightmares, as something cold arrives in their small town.', 349, 'img/book11.jpg'),
 (11, 'It', 'Stephen King', 'Horror Fiction', 'In the town of Derry, a shape-shifting evil preys on children. Seven friends face it as kids and must return as adults to finish what they started.', 499, 'img/book12.jpg'),
 (12, 'The Exorcist', 'William Peter Blatty', 'Horror Fiction', 'When her twelve-year-old daughter begins to change in terrifying ways, a desperate mother turns to two priests for help.', 299, 'img/book13.jpg'),
 (13, 'The Silent Patient', 'Alex Michaelides', 'Mystery', 'Alicia Berenson shoots her husband five times and never speaks another word. Psychotherapist Theo Faber is determined to find out why.', 399, 'img/book14.jpg'),
 (14, 'Gone Girl', 'Gillian Flynn', 'Mystery', 'On the morning of their fifth anniversary, Amy Dunne disappears, and every clue points at her husband Nick. A twisting story of marriage and lies.', 399, 'img/book15.jpg'),
 (15, 'One of Us Is Lying', 'Karen M. McManus', 'Mystery', 'Five students walk into detention. Only four walk out alive, and every one of them has a secret worth killing for.', 349, 'img/book16.jpg');
