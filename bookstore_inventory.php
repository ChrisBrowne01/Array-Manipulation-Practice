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

# --- Implement the following functions: ---

/**
 * Adds a new book to the inventory.
 * @param array &$inventory The inventory array (passed by reference).
 * @param string $title The title of the book to store.
 * @param string $author The name of the author of the book.
 * @param float $price The price of the book to store 
 * @param int $quantity The quantity of book in stock.
*/
function addBook(&$inventory, $title, $author, $price, $quantity) {
  echo "\n------------------------------------------\n";
  foreach ($inventory as $book) {
    if ($book['title'] === $title) {
      echo "Error: Book '{$title}' already exists.\n";
      return;
    }
  }

  $newBook = [
    "title" => $title,
    "author" => $author,
    "price" => $price,
    "quantity" => $quantity
  ];

  $inventory[] = $newBook;
  echo "Book '{$title}' has successfully been added to inventory.\n";
}

/** 
 * Removes a book from the inventory by its title.
 * @param array &$inventory The inventory array (passed by reference).
 * @param string $title The title of the book to remove.
*/
function removeBook(&$inventory, $title) {
  echo "\n------------------------------------------\n";
  for ($i = 0; $i < count($inventory); $i++) {
      // echo $inventory[$i]['title'] . "\n";
      if ($inventory[$i]['title'] === $title) {
        array_splice($inventory, $i, 1);
        echo "Book called '{$title}' has been removed.\n";
        return true;
    }
  }
  if (!in_array($title, $inventory)) {
    echo "Error: Can not remove book as '{$title}' was not found.\n";
    return false;
  } 
}

/**
 * Updates the quantity of an book in the inventory.
 * @param array &$inventory The inventory array (passed by reference).
 * @param string $title The title of the book to update.
 * @param int $newQuantity The new quantity for the book.
*/
function updateQuantity(&$inventory, $title, $newQuantity) {
  $itemFound = false; 
  $i  = 0;
  
  echo "------------------------------------------\n";
  // check quantity is a number and not negative
  if (!is_int($newQuantity)) {
    echo "Error: Please enter a numeric value. (No decimal numbers).\n";
    return false;
  }
  if ($newQuantity < 0) {
    echo "Error: Book quantity cannot be below zero\n";
    return false;
  }
  // Use a while loop with an index to find and update the book.
  while ($i < count($inventory)) {
    if ($inventory[$i]['title'] === $title) {
      $inventory[$i]['quantity'] = $newQuantity;
      echo "Updated {$title} quantity. New quantity: {$newQuantity}\n";
      $itemFound = true;
      break;
    }
    $i++;
  }
  if (!$itemFound) {
    echo "Error: Book not found: {$title}.\n";
  }
}

/**
 * Sorts the inventory by the specified property (title, author, price, or quantity).
 * @param array &$inventory The inventory array (passed by reference).
 * @param string $sortBy The property to sort by.
 */
function sortInventory(&$inventory, $sortBy) {
  echo "\n------------------------------------------\n";
  echo "Sorting inventory by '{$sortBy}'...\n";
    
  usort($inventory, function($a, $b) use ($sortBy) {
    if (!isset($a[$sortBy]) || !isset($b[$sortBy])) {
      return 0; // Handle cases where the key doesn't exist.
    }
    // For string comparisons
    if (is_string($a[$sortBy])) return strcmp($a[$sortBy], $b[$sortBy]);        
    // For numeric comparisons
    if ($a[$sortBy] == $b[$sortBy]) return 0;
    return ($a[$sortBy] < $b[$sortBy]) ? -1 : 1;
  });
  echo "Inventory sorted successfully.\n";
}

echo "Welcome to Bookstore Inventory System:\n";
echo "------------------------------------------\n\n";

// Adding a book to inventory.
addBook($inventory, "Tee", "chirstina", 10.00, 10); // Add book
print_r($inventory);

// Error handing for adding a book to the inventory.
addBook($inventory, "Tee", "chirstina", 10.00, 10); // Try adding book with same title
print_r($inventory);

// Removing book from inventory.
removeBook($inventory, "Tee"); // Remove book
print_r($inventory);

// Error handing for removing a book from inventory.
removeBook($inventory, "Tee"); // Try to remove book again
print_r($inventory);

// Updating book stock quantity in inventory.
updateQuantity($inventory, "Dead Redhead",20); // Update quantity
// print_r($inventory);

// Error handling for updating quantity for a book that does not exist.
updateQuantity($inventory, "Tee", 15); // Try updating quantity for book not in inventory
print_r($inventory);

// Error handling for updating book stock to negative quantity.
updateQuantity($inventory, "1984", -15); // Update quantity to negative value
print_r($inventory);

// Error handling for updating book stock to negative quantity.
updateQuantity($inventory, "1984", "s"); // Try updating quantity with non integer value
print_r($inventory);

// Sorting the inventory by different properties
sortInventory($inventory, 'title');
print_r($inventory);

sortInventory($inventory, 'quantity');
print_r($inventory);

sortInventory($inventory, 'price');
print_r($inventory);

echo "\n------------------------------------------\n";
// echo "Final result:\n";
// print_r($inventory);
?>