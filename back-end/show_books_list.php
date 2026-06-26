<?php
class ShowBookList
{
    public static function  GetBooks($subject_id, $search_condition, $search_input)
    {
        $servername = "localhost";  // or your DB server name
        $username = "root";         // your MySQL username
        $password = "";             // your MySQL password
        $dbname = "library";  // your database name
        // 2. Create a connection
        $conn = new mysqli($servername, $username, $password, $dbname);
        // 3. Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        // 6. Prepare SQL statement
        $sql = " SELECT  bookid,title , author, subject_id, pdfname, books_pic FROM tblbooks  WHERE subject_id =? ";

        //search fo title & author
        if (!empty($search_condition)) {

            if ($search_condition == "title") {
                $sql .= "AND title LIKE ?";
            } elseif ($search_condition == "author") {
                $sql .= "AND author LIKE ? ";
            }
        }

        // 7. Prepare and bind
        $stmt = $conn->prepare($sql);
        
        if (!empty($search_condition)) {
            $stmt->bind_param("is", $subject_id, $search_input);
        } else {
            $stmt->bind_param("i", $subject_id);
        }
        // 8. Execute and check result
        $stmt->execute();
        $result = $stmt->get_result();
        $books = $result->fetch_all(MYSQLI_ASSOC);

        // 9. Close connection
        $stmt->close();
        $conn->close();
        return $books;
    }
}
