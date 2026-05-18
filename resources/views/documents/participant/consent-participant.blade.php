<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 15mm 20mm;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.4;
            color: #000;
        }

        .header {
            font-size: 14pt;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .row {
            margin-bottom: 8px;
            text-align: justify;
        }

        .label {
            font-weight: bold;
        }

        /* === Блок подписей (Native CSS for dompdf) === */
        .signature-wrapper {
            margin-top: 40px;
            overflow: hidden;
            /* clearfix */
        }

        .signature-left {
            float: left;
            width: 65%;
        }

        .signature-right {
            float: right;
            width: 30%;
            text-align: right;
            padding-top: 20px;
        }

        .sig-row {
            margin-bottom: 18px;
        }

        .sig-label {
            font-weight: bold;
            display: inline-block;
            width: 130px;
        }

        .sig-line {
            display: inline-block;
            width: 90px;
            border-bottom: 1px solid #000;
            text-align: center;
            font-size: 10pt;
            color: #666;
            vertical-align: bottom;
        }

        .sig-name {
            display: inline-block;
            width: 160px;
            text-align: center;
            font-size: 11pt;
            vertical-align: bottom;
        }

        .sig-hint {
            display: block;
            font-size: 9pt;
            color: #555;
            margin-left: 130px;
            margin-top: 2px;
        }
    </style>
</head>

<body>
    <div class="header">СОГЛАСИЕ<br>на обработку персональных данных участника олимпиады</div>

    <div class="row"><span class="label">1. Ф.И.О. (полностью) субъекта персональных данных:</span>
        {{ $participant->user->fullName }}</div>
    <div class="row"><span class="label">2. Оператор:</span> Государственное бюджетное профессиональное
        образовательное учреждение Иркутской области «Иркутский авиационный техникум». г. Иркутск, 664025, ул. Ленина,
        5«а»</div>
    <div class="row"><span class="label">3. Цель обработки персональных данных:</span> участие в
        {{ $olympiad->declined_name ?? $olympiad->name }}</div>
    <div class="row"><span class="label">4. Перечень персональных данных:</span> фамилия, имя, отчество; контактные
        телефоны;</div>
    <div class="row"><span class="label">5. К общедоступным отнести:</span> фамилия, имя, отчество.</div>
    <div class="row"><span class="label">6. Перечень действий с персональными данными:</span> сбор, хранение,
        накопление, уточнение, передача, уничтожение путем неавтоматизированной и автоматизированной обработки.</div>
    <div class="row"><span class="label">7. Срок действия согласия:</span> с момента регистрации до 6 мес. после
        окончания (авто) / 75 лет (неавто).</div>
    <div class="row"><span class="label">8. Порядок отзыва:</span> по письменному заявлению. Уничтожение в 3 дня.
    </div>
    <div class="row"><span class="label">9. С данным согласием ознакомлен, с его условиями согласен.</span></div>

    <div class="signature-wrapper">
        <div class="signature-left">
            <div class="sig-row">
                <span class="sig-label">Студент:</span>
                <span class="sig-line">подпись</span>
                <span class="sig-name">{{ $participant->user->fullName }}</span>
            </div>
            <div class="sig-row">
                <span class="sig-label">Законный представитель:</span>
                <span class="sig-line">подпись</span>
                <span class="sig-name">__________________________</span>
                <span class="sig-hint">(ф.и.о. полностью)</span>
            </div>
        </div>
        <div class="signature-right">
            Дата подписания: «___» __________ {{ $date }}г.
        </div>
    </div>
</body>

</html>
