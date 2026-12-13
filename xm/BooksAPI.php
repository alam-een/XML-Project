<?php
header("Content-Type: text/xml; charset=UTF-8");

$conn = new mysqli("localhost", "root", "", "library");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$max_price = isset($_POST['max_price']) && $_POST['max_price'] !== "" ? floatval($_POST['max_price']) : 1000;
$category  = isset($_POST['category']) ? $_POST['category'] : "All";

if ($category == "All") {
    $sql = "SELECT * FROM books WHERE Price <= $max_price";
} else {
    $category_safe = $conn->real_escape_string($category);
    $sql = "SELECT * FROM books WHERE Price <= $max_price AND Category = '$category_safe'";
}

$result = $conn->query($sql);

$xml = new DOMDocument("1.0", "UTF-8");
$xml->formatOutput = true;

$library = $xml->createElement("Library");
$xml->appendChild($library);

if ( $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $book = $xml->createElement("Book");
        $book->setAttribute("Category", $row['Category']);
        $library->appendChild($book);

        $id = $xml->createElement("BookID", $row['BookID']);
        $book->appendChild($id);

        $details = $xml->createElement("Details");
        $book->appendChild($details);

        $title = $xml->createElement("Title", htmlspecialchars($row['Title']));
        $details->appendChild($title);

        $author = $xml->createElement("Author", htmlspecialchars($row['Author']));
        $details->appendChild($author);

        $price = $xml->createElement("Price", $row['Price']);
        $book->appendChild($price);
    }
}

$xml->save("Books.XML");
echo $xml->saveXML();

$conn->close();
?>