<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
    <style>
        :root {
            --bg-color: #f4f6f9;
            --card-bg: #ffffff;
            --text-main: #333333;
            --warning: #ff922b;
            --warning-hover: #f76707;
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
            border-color: var(--warning);
            box-shadow: 0 0 0 3px rgba(255, 146, 43, 0.15);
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

        .btn-warning {
            background-color: var(--warning);
            color: white;
        }

        .btn-warning:hover {
            background-color: var(--warning-hover);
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
        <h2>Update Student Record</h2>
        <form action="/update" method="post">
            @csrf
            @method("PUT")
            <input type="hidden" name="studentId" value="{{ $data->id }}">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" name="studentName" id="name" value="{{ $data->studentName }}" required>
            </div>
            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" name="studentAge" id="age" value="{{ $data->studentAge }}" min="1" max="120" required>
            </div>
            <div class="form-group">
                <label for="marks">Marks (%)</label>
                <input type="number" name="studentMarks" id="marks" value="{{ $data->studentMarks }}" min="0" max="100" required>
            </div>
            <div class="btn-group">
                <a href="index.html" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-warning">Update Changes</button>
            </div>
        </form>
    </div>

</body>

</html>