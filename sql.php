Question 1) display all columns and all rows from the posts table

Answare:
SELECT * from posts;


Question 2) show the post titles along with the
corresponding author’s name
Answare:

SELECT posts.title, users.name AS author
FROM posts INNER JOIN users ON posts.author_id = users.id;

Question 3) Inserts a new row into the posts table with the "My new value for user 2" values for author_id = 2
Answare:
INSERT INTO posts (author_id, title) VALUES (2, 'My new value for user 2');

Question 4) change the title of the post with id = 1 to 'Updated First Post'
Answare:
UPDATE posts SET title = "Kazi Reaz" WHERE posts.id = 1;

Question 5) Find the number of posts written by each author
Answare:
SELECT users.name, COUNT(posts.id) AS total_posts FROM users LEFT JOIN posts ON users.id = posts.author_id GROUP BY
users.id;

Question 6) display the newest posts first
Answare:
SELECT * FROM posts ORDER BY created_at DESC LIMIT 1;

Question 7) display the newest two (02) posts
Answare:
SELECT * FROM posts ORDER BY created_at DESC LIMIT 2;

Question 8) show only those posts that have comments.
Answare:
SELECT posts.title, comments.body AS comment FROM posts INNER JOIN comments ON posts.id = comments.post_id ;

Question 9) display multiple tags of a single post as comma-separated values
Answare:
SELECT posts.title, GROUP_CONCAT(tags.name SEPARATOR ', ') AS tags, comments.body AS comment
FROM posts
JOIN post_tag ON posts.id = post_tag.post_id
JOIN tags ON post_tag.tag_id = tags.id
JOIN comments ON comments.post_id = posts.id
GROUP BY posts.id, comments.id;