<?php
/**
 * Project name: Array Manipulation Practice
 * Description: This activity demonstrates creating, manipulating, and sorting arrays 
 * in PHP to create a simple inventory management system for a small bookstore.
 */

# --- Define inventory items using an associative array ---
$inventory = [
  [
    "title" => "To Kill a Mockingbird",
    "author" => "Nelle Harper Lee",
    "price" => 8.99,
    "quantity" => 150
  ],
  [
    "title" => "1984",
    "author" => "George Orwell",
    "price" => 10.99,
    "quantity" => 20
  ],
  [
    "title" => "The Great Gatsby",
    "author" => "F. Scott Fitzgerald",
    "price" => 6.50,
    "quantity" => 80
  ],
  [
    "title" => "Dead Redhead",
    "author" => "Tracey Herd",
    "price" => 8.60,
    "quantity" => 75
  ],
  [
    "title" => "Galliano: Fashion's Enfant Terrible",
    "author" => "David Foy",
    "price" => 18.00,
    "quantity" => 8
  ]
];

$inventory = [];

# --- Implement the following functions: ---

// Adds a new book to the inventory.
function addBook($inventory, $title, $author, $price, $quantity) {
  foreach ($inventory as $book) {
    if (!in_array($title)) {
      array_push(
        $inventory,
        [
          "title" => $title,
          "author" => $author,
          "price" => $price,
          "quantity" => $quantity
        ] 
      );
    }
    echo "Book '{$title}' has successfully been added to inventory.";
  }
}

// Removes a book from the inventory by its title.
function removeBook($inventory, $title) {

}

// Updates the quantity of a book in the inventory.
/**
 * Updates the quantity of an item in the inventory.
 * @param array &$inventory The inventory array (passed by reference).
 * @param string $title The name of the item to update.
 * @param int $newQuantity The new quantity for the item.
*/
function updateQuantity(&$inventory, $title, $newQuantity) {
  $itemFound = false; 
  $i  = 0;

  // Use a while loop with an index to find and update the item.
  while ($i < count($inventory)) {
    if ($inventory[$i]['item_name'] === $title) {
      $inventory[$i]['quantity'] = $newQuantity;
      echo "Updated {$title} quantity. New quantity: {$newQuantity}\n";
      $itemFound = true;
      break;
    }
    $i++;
  }
  if (!$itemFound) {
    echo "Item not found: {$title}.\n";
  }
}

// Sorts the inventory by the specified property (title, author, price, or quantity).
function sortInventory($inventory, $sortBy) {

}
?>