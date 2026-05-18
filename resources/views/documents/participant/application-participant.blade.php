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
    <div class="header">ЗАЯВКА НА УЧАСТИЕ<br>в
        {{ $application->olympiad->declined_name ?? $application->olympiad->name }}</div>

    <table>
        <tr>
            <td>ФИО участника (полностью)</td>
            <td>{{ $application->participant->user->fullName }}</td>
        </tr>
        <tr>
            <td>Дата рождения</td>
            <td>{{ $application->participant->birth_date->format('d.m.Y') }}</td>
        </tr>
        <tr>
            <td>Курс обучения</td>
            <td>{{ $application->participant->course }}</td>
        </tr>
        <tr>
            <td>Специальность</td>
            <td>{{ $application->participant->educationDirection->name ?? '—' }}</td>
        </tr>
        <tr>
            <td>Полное наименование ПОО</td>
            <td>{{ $application->participant->educationSchool->full_name }}</td>
        </tr>
        <tr>
            <td>ФИО руководителя, телефон</td>
            <td>{{ $application->educationManager->user->fullName }}<br>{{ $application->educationManager->user->phone ?? '—' }}
            </td>
        </tr>
    </table>

    <div class="footer">
        Директор ПОО: ______________________ (подпись)
    </div>
</body>

</html>
