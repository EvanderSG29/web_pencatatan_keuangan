# TODO: Implement CRUD for Kategori and Transaksi

## 1. Update Models
- [x] Update Kategori model: Add table name, fillable fields, and relationship to Transaksi
- [x] Update Transaksi model: Add table name, fillable fields, and relationship to Kategori

## 2. Update Controllers
- [x] Implement full CRUD methods in KategoriController (index, create, store, show, edit, update, destroy)
- [x] Implement full CRUD methods in TransaksiController (index, create, store, show, edit, update, destroy)
- [x] Update HomeController: Add statistics calculations for dashboard

## 3. Update Views
- [x] Update kategori/index.blade.php: Display list of categories in Indonesian
- [x] Update kategori/create.blade.php: Form to create new category in Indonesian
- [x] Update kategori/show.blade.php: Detail view for category
- [x] Update kategori/edit.blade.php: Edit form for category
- [x] Update Transaksi/index.blade.php: Display list of transactions with category in Indonesian
- [x] Update Transaksi/create.blade.php: Form to create new transaction with dropdown for category in Indonesian
- [x] Update Transaksi/show.blade.php: Detail view for transaction
- [x] Update Transaksi/edit.blade.php: Edit form for transaction
- [x] Update home.blade.php: Make dashboard statistics boxes work with actual data

## 4. Update Routes
- [x] Add resource routes for kategori and transaksi in web.php

## 5. Testing
- [x] User ran critical trials and reported missing kategori.edit view - fixed by creating the view
- [x] User requested dashboard statistics - implemented with real data calculations
