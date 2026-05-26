<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            ...
        }

        .header {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 14pt;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        td {
            padding: 8px;
            vertical-align: middle;
        }

        td:first-child {
            width: 45%;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">ЗАЯВКА<br>на руководителя команды участников
        {{ $group->olympiad->declined_name ?? $group->olympiad->name }}</div>

    <table>
        <tr>
            <td>ФИО руководителя команды (полностью)</td>
            <td>{{ $group->educationManager->user->fullName }}</td>
        </tr>
        <tr>
            <td>Место работы (полное наименование ПОО)</td>
            <td>{{ $group->educationManager->school->full_name ?? '' }}</td>
        </tr>
        <tr>
            <td>Должность</td>
            <td>{{ $group->educationManager->position ?? 'Преподаватель / руководитель' }}</td>
        </tr>
    </table>

    <div class="footer">
        Директор ПОО: ______________________ (подпись)
    </div>
</body>

</html>
