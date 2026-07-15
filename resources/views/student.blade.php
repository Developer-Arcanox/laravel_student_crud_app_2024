<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
    <style>
        :root {
            --bg-color: #f4f6f9;
            --card-bg: #ffffff;
            --text-main: #333333;
            --text-muted: #6b7280;
            --primary: #5c7cfa;
            --primary-hover: #4263eb;
            --border-color: #f1f3f5;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --radius: 12px;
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

        .profile-card {
            width: 100%;
            max-width: 400px;
            background: var(--card-bg);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .profile-header {
            background-color: #edf2ff;
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid #dbe4ff;
        }

        .avatar {
            width: 70px;
            height: 70px;
            background-color: var(--primary);
            color: white;
            font-size: 28px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 12px auto;
            box-shadow: 0 4px 10px rgba(92, 124, 250, 0.3);
        }

        .profile-header h2 {
            margin: 0;
            color: #2b2d42;
            font-size: 22px;
        }

        .profile-header p {
            margin: 5px 0 0 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        .profile-body {
            padding: 25px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .label {
            font-weight: 500;
            color: var(--text-muted);
        }

        .value {
            font-weight: 600;
            color: var(--text-main);
        }

        .profile-footer {
            padding: 0 25px 25px 25px;
            text-align: center;
        }

        .btn {
            display: block;
            text-decoration: none;
            padding: 12px;
            background-color: #f1f3f5;
            color: #495057;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.2s;
        }

        .btn:hover {
            background-color: #e9ecef;
        }
    </style>
</head>

<body>

    <div class="profile-card">
        <div class="profile-header">
            <div class="avatar">AV</div>
            <h2>{{ $data->studentName }}</h2>
            <p>Student ID: #{{ $data->id }}</p>
        </div>
        <div class="profile-body">
            <div class="info-row">
                <span class="label">Age</span>
                <span class="value">{{ $data->studentAge}} Years</span>
            </div>
            <div class="info-row">
                <span class="label">Academic Performance</span>
                <span class="value" style="color: #2b8a3e;">{{ $data->studentMarks }}% (Grade
                    @if($data->studentMarks < 50)
                        F
                        @elseif($data->studentMarks < 60)
                            D
                            @elseif($data->studentMarks < 70)
                                C
                                @elseif($data->studentMarks < 80)
                                    B
                                    @elseif($data->studentMarks < 90)
                                        A
                                        @else
                                        S
                                        @endif
                                        )</span>
            </div>
        </div>
        <div class="profile-footer">
            <a href="/" class="btn">Back to Registry</a>
        </div>
    </div>

</body>

</html>