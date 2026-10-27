<?php
// Database Connection
$host = 'localhost';
$db = 'it3a_lab_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host; dbname=$db; charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

try{
    $pdo = new PDO($dsn, $user, $pass, $options);
}catch(PDOException $e){
    die("Database connection failed" . $e->getMessage());
}

// Session
session_start();

// Determine current section
$section = $_GET['section'] ?? 'students';

// CRUD Operations
$action = $_GET['action'] ?? '';

//----------------------------------
//Students
//----------------------------------

//Fetch students
if($section === 'students'){
    $stmt = $pdo->query("
        SELECT *
        FROM students
        ORDER by student_id DESC
        ");

        $students = $stmt->fetchAll();
}

// Create Student
if($section==='students' && $action==='create'){
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $firstName = trim($_POST['student_first_name'] ?? '');
        $lastName = trim($_POST['student_last_name'] ?? '');
        $course = trim($_POST['student_course'] ?? '');
        if($firstName !== '' && $lastName !='' && $course !==''){

        $sql=("
            INSERT INTO students (
                student_first_name,
                student_last_name,
                student_course
            )
            VALUES (?,?,?)
        ");

      $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $firstName,
            $lastName,
            $course
        ]);

        $_SESSION['alert'] = 'Student Saved Successfully';

        header("Location: index.php?section=students");
        exit;


        }
    }

}

// Update Student
if($section==='students' && $action==='update'){
    $studentId = (int) ($_GET['id'] ?? 0);

    // Retrieve Student Information
    $stmt = $pdo->prepare("
        SELECT *
        FROM students
        WHERE student_id = ?
    ");

    $stmt->execute([$studentId]);

    $student = $stmt->fetch();

    // Update Student Info
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $firstName = trim($_POST['student_first_name'] ?? '');
        $lastName = trim($_POST['student_last_name'] ?? '');
        $course = trim($_POST['student_course'] ?? '');
        if($firstName !== '' && $lastName !='' && $course !==''){

        $sql =("
            UPDATE students
            SET
                student_first_name=?,
                student_last_name=?,
                student_course =?
            WHERE student_id =?
        ");

      $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $firstName,
            $lastName,
            $course,
            $studentId
        ]);

         $_SESSION['alert'] = 'Student Update Successfully';

        header("Location: index.php?section=students");
        exit;


        }
    }
}


//--------------------------------
// Books
//--------------------------------

if($section === 'books'){
    $stmt = $pdo->query("
        SELECT *
        FROM books
        ORDER by book_id DESC
        ");

        $books = $stmt->fetchAll();
}

// Create Book
if($section==='books' && $action==='create'){
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $bookTitle = trim($_POST['book_title'] ?? '');
        $bookAuthor = trim($_POST['book_author'] ?? '');
        $category = trim($_POST['book_category'] ?? '');
        if($bookTitle !== '' && $bookAuthor !='' && $category !==''){

        $sql=("
            INSERT INTO books (
                book_title,
                book_author,
                book_category
            )
            VALUES (?,?,?)
        ");

      $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $bookTitle,
            $bookAuthor,
            $category
        ]);

         $_SESSION['alert'] = 'Book Saved Successfully';

        header("Location: index.php?section=books");
        exit;


        }
    }

}

// Update Books
if($section==='books' && $action==='update'){
    $book_id = (int) ($_GET['id'] ?? 0);

    // Retrieve Student Information
    $stmt = $pdo->prepare("
        SELECT *
        FROM books
        WHERE book_id = ?
    ");

    $stmt->execute([$book_id]);

    $book = $stmt->fetch();

    // Update Book Info
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $bookTitle = trim($_POST['book_title'] ?? '');
        $bookAuthor = trim($_POST['book_author'] ?? '');
        $category = trim($_POST['book_category'] ?? '');
        if($bookTitle !== '' && $bookAuthor !='' && $category !==''){

        $sql =("
            UPDATE books
            SET
                book_title=?,
                book_author=?,
                book_category =?
            WHERE book_id =?
        ");

      $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $bookTitle,
            $bookAuthor,
            $category,
            $book_id
        ]);

         $_SESSION['alert'] = 'Book Updated Successfully';

        header("Location: index.php?section=books");
        exit;


        }
    }
}

//--------------------------------
// Borrow
//--------------------------------

// Fetch Borrow Records

if($section === 'borrow'){
    // Fetch Students for borrow form
    $stmt=$pdo->query("
        SELECT
            student_id,
            student_first_name,
            student_last_name
        FROM students
        ORDER by student_last_name,student_first_name
    ");
    $students = $stmt->fetchAll();
    // Fecth Books for borrow form

    $stmt=$pdo->query("
        SELECT
            book_id,
            book_title,
            book_author
        FROM books
        ORDER by book_title
    ");

    $books = $stmt->fetchALL();

        // Fetch Borrow Records for table
    $stmt = $pdo->query("
        SELECT
            borrow.borrow_id,
            borrow.borrow_date,
            borrow.borrow_return_date,
            students.student_first_name,
            students.student_last_name,
            books.book_title,
            books.book_author
        FROM borrow
        INNER JOIN students
            ON borrow.student_id = students.student_id
        INNER JOIN books
            ON borrow.book_id = books.book_id
        ORDER BY borrow.borrow_id DESC
    ");

    $borrows = $stmt->fetchAll();
    


}

// Borrow a Book
 if($_SERVER['REQUEST_METHOD'] === 'POST'){
        
        $studentId = (int)($_POST['student_id'] ?? 0);
        $bookId = (int)($_POST['book_id'] ?? 0);

        if($studentId > 0 && $bookId > 0){
            
            // Check if student has an unreturned book
            $stmt = $pdo->prepare("
                SELECT borrow_id
                FROM borrow
                WHERE student_id=?
                  AND borrow_return_date IS NULL
                LIMIT 1
            ");

            $stmt->execute([$studentId]);
            $studentBorrow = $stmt->fetch();

            if($studentBorrow){
                $_SESSION['alert'] = 'This student cannot borrow another book because a previous book has not been returned';
            } else {
                
                // Check if book is already returned
                $stmt = $pdo->prepare("
                    SELECT borrow_id
                    FROM borrow
                    WHERE book_id=?
                      AND borrow_return_date IS NULL
                    LIMIT 1
                ");

                $stmt->execute([$bookId]);
                $bookBorrow = $stmt->fetch();

                if($bookBorrow){
                    $_SESSION['alert'] = 'This book cannot be borrowed because it has not been returned';
                }else{
                    
                    // Create borrow record finally
                    $stmt = $pdo->prepare("
                        INSERT INTO borrow(
                            student_id,
                            book_id
                        )
                        VALUES(?,?)
                    ");

                    $stmt->execute([
                        $studentId,
                        $bookId
                    ]);

                    $_SESSION['alert'] = 'Book borrowed successfully';
                }
            
            }
            header("Location: index.php?section=borrow");
            exit;
        }
        
    }


// Return a Book
if($section==='borrow' && $action==='return'){
    
    $borrowId = (int) ($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("
        UPDATE borrow
        SET borrow_return_date = CURRENT_TIMESTAMP
        WHERE borrow_id = ?
    ");

    $stmt->execute([$borrowId]);

    $_SESSION['alert'] = 'Book returned successfully';

    header("Location: index.php?section=borrow");
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library System</title>
</head>
<body>
    <h1>Hello Manager</h1>
</body>
<?php if (isset($_SESSION['alert'])): ?>
    <script>
        alert(<?=json_encode($_SESSION['alert']) ?>);
    </script>

    <?php unset($_SESSION['alert']); ?>

<?php endif; ?>

</html>