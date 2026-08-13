<?php
// Multidimensional Array storing book records
function getBooksData() {
    return [
        [
            "id" => "BK001",
            "title" => "PHP & MySQL Web Development",
            "category" => "Programming",
            "status" => "Available"
        ],
        [
            "id" => "BK002",
            "title" => "Learning Web Design: HTML, CSS, JavaScript",
            "category" => "Web Development",
            "status" => "Borrowed"
        ],
        [
            "id" => "BK003",
            "title" => "Clean Code: A Handbook of Agile Software Craftsmanship",
            "category" => "Software Engineering",
            "status" => "Available"
        ],
        [
            "id" => "BK004",
            "title" => "Introduction to Algorithms <script>alert('xss')</script>", // Sanitization test record
            "category" => "Computer Science",
            "status" => "Maintenance"
        ],
        [
            "id" => "BK005",
            "title" => "Design Patterns: Elements of Reusable Object-Oriented Software",
            "category" => "Software Architecture",
            "status" => "Available"
        ]
    ];
}

/**
 * Returns a Bootstrap badge class based on book availability status
 */
function checkAvailability($status) {
    switch (trim($status)) {
        case 'Available':
            return 'bg-success';
        case 'Borrowed':
            return 'bg-warning text-dark';
        case 'Maintenance':
            return 'bg-danger';
        default:
            return 'bg-secondary';
    }
}
?>