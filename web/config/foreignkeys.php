<?php

return [
    // Nama kolom foreign key di tabel projects yang merujuk ke users
    'projects_user' => 'user_id', // Ganti dengan nama kolom yang benar di database Anda
    
    // Nama kolom foreign key di tabel boards yang merujuk ke projects
    'boards_project' => 'project_id', // Ganti dengan nama kolom yang benar di database Anda
    
    // Nama kolom foreign key di tabel cards yang merujuk ke boards
    'cards_board' => 'board_id', // Ganti dengan nama kolom yang benar di database Anda
    
    // Nama kolom foreign key di tabel cards yang merujuk ke users
    'cards_user' => 'user_id', // Ganti dengan nama kolom yang benar di database Anda
];