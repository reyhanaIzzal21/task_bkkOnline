<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Figtree', sans-serif;
    }

    .sidebar {
        min-height: 100vh;
        background: rgb(10, 10, 160);
        color: white;
    }

    .sidebar .nav-link {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 8px;
        transition: all 0.3s ease;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        background-color: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .main-content {
        padding: 30px;
    }

    .table-container {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead {
        background-color: #667eea;
        color: white;
    }

    .table th {
        border: none;
        font-weight: 600;
        padding: 15px;
    }

    .table td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #e9ecef;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .btn-action {
        padding: 6px 12px;
        margin-right: 5px;
        font-size: 0.85rem;
        border-radius: 5px;
    }

    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .header-section h1 {
        margin: 0;
        color: #333;
        font-weight: 700;
    }

    .search-box {
        width: 300px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 20px;
        color: #dee2e6;
    }

    .badge-male {
        background-color: #0dcaf0;
        color: white;
    }

    .badge-female {
        background-color: #d63384;
        color: white;
    }

    .no-data {
        color: #999;
    }
</style>
