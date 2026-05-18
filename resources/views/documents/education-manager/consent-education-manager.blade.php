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

        .row {
            margin-bottom: 6px;
            line-height: 1.4;
        }

        .label {
            font-weight: bold;
        }

        .signature {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }

        .sign-line {
            border-top: 1px solid #000;
            width: 150px;
            text-align: center;
            padding-top: 5px;
        }
    </style>
</head>

<body>
    <div class="header">СОГЛАСИЕ<br>на обработку персональных данных руководителя команды</div>

    <div class="row"><span class="label">1. Ф.И.О. субъекта персональных данных:</span>
        {{ $manager->user->full_name }}
    </div>
    <div class="row"><span class="label">2. Оператор:</span> Государственное бюджетное профессиональное
        образовательное учреждение Иркутской области «Иркутский авиационный техникум». г. Иркутск, 664025, ул. Ленина,
        5«а»</div>
    <div class="row"><span class="label">3. Цель обработки персональных данных:</span> участие в
        {{ $olympiad->declined_name ?? $olympiad->name }}</div>
    <div class="row"><span class="label">4. Перечень персональных данных:</span> фамилия, имя, отчество; контактные
        телефоны;</div>
    <div class="row"><span class="label">5. К общедоступным отнести:</span> фамилия, имя, отчество.</div>
    <div class="row"><span class="label">6. Перечень действий:</span> сбор, хранение, накопление, уточнение,
        передача, уничтожение путем неавтоматизированной и автоматизированной обработки.</div>
    <div class="row"><span class="label">7. Срок действия согласия:</span><br>
        - начало: с момента регистрации;<br>
        - конец: 6 месяцев после окончания (автоматизированная);<br>
        - конец: 75 лет следующего за датой окончания (неавтоматизированная).</div>
    <div class="row"><span class="label">8. Порядок отзыва:</span> обработка прекращается по письменному заявлению
        субъекта. Уничтожение в трехдневный срок.</div>
    <div class="row"><span class="label">9. С условиями согласен.</span></div>

    <div class="signature">
        <div>Руководитель команды: <span class="sign-line">{{ $manager->user->fullName }}</span></div>
        <div>Дата: «___» __________ {{ \Carbon\Carbon::parse($date)->format('Y') }}г.</div>
    </div>
</body>

</html>
