<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <style>
        :root {
            --bg-color: #f4f6f9;
            --card-bg: #ffffff;
            --text-main: #333333;
            --primary: #5c7cfa;
            --primary-hover: #4263eb;
            --secondary: #adb5bd;
            --secondary-hover: #868e96;
            --border-color: #ced4da;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --radius: 8px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
        }

        .form-card {
            width: 100%;
            max-width: 450px;
            background: var(--card-bg);
            padding: 35px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        h2 {
            margin-top: 0;
            margin-bottom: 25px;
            color: #2b2d42;
            font-weight: 600;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #495057;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
            transition: border-color 0.2s, box-shadow 0.2s;
            background-color: #fbfbfb;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(92, 124, 250, 0.15);
            background-color: #fff;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            flex: 1;
            padding: 12px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 500;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: background 0.2s;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-secondary {
            background-color: #f1f3f5;
            color: #495057;
        }

        .btn-secondary:hover {
            background-color: #e9ecef;
        }
    </style>
</head>

<body>

    <div class="form-card">
        <h2>Add New Student</h2>
        <form action="/add" method="post">
            @csrf
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" name="studentName" id="name" placeholder="e.g. Alice Vance" required>
            </div>
            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" name="studentAge" id="age" placeholder="e.g. 20" min="1" max="120" required>
            </div>
            <div class="form-group">
                <label for="marks">Marks (%)</label>
                <input type="number" name="studentMarks" id="marks" placeholder="e.g. 88" min="0" max="100" required>
            </div>
            <div class="btn-group">
                <a href="index.html" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Record</button>
            </div>
        </form>
    </div>

</body>

</html>