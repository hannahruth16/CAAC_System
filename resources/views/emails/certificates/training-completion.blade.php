<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        :root {
            --caac-dark: #03351F;
            --caac-gold: #D5A52C;
            --caac-light-green: #fffff;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 0;
            padding: 25px;
            color: #333333;
        }

        .certificate {
            border: 9px double  var(--caac-dark);
            padding: 12px;
            box-sizing: border-box;
            text-align: center;
            height: 185mm;
        }

        .inner-border {
            border: 1px solid #D5A52C;
            padding: 40px 35px;
            box-sizing: border-box;
            position: relative;
        }

        .top-label {
            color: var(--caac-gold);
            font-size: 10px;
            letter-spacing: 4px;
            font-weight: bold;
            margin-top: 5px;
        }

        .cooperative {
            color: var(--caac-dark);
            font-family: DejaVu Serif, serif;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-top: 12px;
        }

        .subtitle {
            font-size: 10px;
            color: #777777;
            letter-spacing: 2px;
            margin-top: 5px;
        }

        .divider {
            color: var(--caac-gold);
            font-size: 17px;
            margin: 14px 0;
        }

        .certificate-title {
            font-family: DejaVu Serif, serif;
            font-size: 39px;
            font-weight: bold;
            color: var(--caac-dark);
            letter-spacing: 2px;
            margin-top: 8px;
        }

        .presented {
            font-size: 12px;
            color: #666666;
            letter-spacing: 2px;
            margin-top: 23px;
        }

        .recipient {
            font-family: DejaVu Serif, serif;
            font-size: 30px;
            font-weight: bold;
            color: var(--caac-dark);
            margin-top: 15px;
            margin-bottom: 7px;
        }

        .recipient-line {
            width: 65%;
            border-top: 1px solid var(--caac-gold);
            margin: 0 auto;
        }

        .description {
            font-size: 13px;
            line-height: 1.8;
            margin: 18px auto 8px;
            max-width: 680px;
            color: #555555;
        }

        .course-name {
            font-family: DejaVu Serif, serif;
            font-size: 21px;
            font-weight: bold;
            color: var(--caac-dark);
            margin: 13px auto;
        }

        .completion-text {
            font-size: 12px;
            color: #555555;
            line-height: 1.7;
            margin-top: 10px;
        }

        .date {
            font-size: 12px;
            color: #333333;
            margin-top: 12px;
        }

        .footer {
            width: 100%;
            margin-top: 34px;
        }

        .footer td {
            width: 50%;
            text-align: center;
            vertical-align: bottom;
        }

        .signature-line {
            border-top: 1px solid #555555;
            width: 190px;
            margin: 0 auto 7px;
        }

        .signatory {
            font-size: 11px;
            font-weight: bold;
            color: var(--caac-dark);
        }

        .position {
            font-size: 10px;
            color: #777777;
            margin-top: 3px;
        }

        .certificate-number {
            position: absolute;
            /* bottom: 7px; */
            left: 0;
            right: 0;
            font-size: 9px;
            color: #888888;
            letter-spacing: 1px;
        }

        .gold {
            color: var(--caac-gold);
        }

    </style>
</head>

<body>

<div class="certificate">

    <div class="inner-border">

        <div class="top-label">
            CERTIFICATE OF RECOGNITION
        </div>

        <div class="cooperative">
            CAVALIERS AGARWOOD AGRICULTURE COOPERATIVE
        </div>

        <div class="subtitle">
            CAAC MEMBERSHIP MANAGEMENT SYSTEM
        </div>

        <div class="divider">
            ✦ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ ✦
        </div>

        <div class="certificate-title">
            CERTIFICATE OF COMPLETION
        </div>

        <div class="presented">
            THIS CERTIFICATE IS PROUDLY PRESENTED TO
        </div>

        <div class="recipient">
            {{ strtoupper($applicant_name) }}
        </div>

        <div class="recipient-line"></div>

        <div class="description">
            In recognition of successfully completing the training program
            conducted under the Cavaliers Agarwood Agriculture Cooperative (CAAC).
        </div>

        <div class="course-name">
            {{ strtoupper($course_name) }}
        </div>

        <div class="completion-text">
            This certificate is awarded in acknowledgment of the recipient's
            participation and successful completion of the above-mentioned
            training program as part of the cooperative's mandatory
            membership education requirements.
        </div>

        <div class="date">
            Given this
            <strong>{{ \Carbon\Carbon::parse($completion_date)->format('jS') }}</strong>
            day of
            <strong>{{ \Carbon\Carbon::parse($completion_date)->format('F Y') }}</strong>.
        </div>

        <table class="footer">
            <tr>
                <td>
                    <div class="signature-line"></div>

                    <div class="signatory">
                        {{ $secretary_name ?? 'Authorized Cooperative Secretary' }}
                    </div>

                    <div class="position">
                        Cooperative Secretary
                    </div>
                </td>

                <td>
                    <div class="signature-line"></div>

                    <div class="signatory">
                        {{ $chairperson_name ?? 'Authorized Chairperson' }}
                    </div>

                    <div class="position">
                        Cooperative Chairperson
                    </div>
                </td>
            </tr>
        </table>

        <div class="certificate-number">
            CERTIFICATE NO.: {{ $certificate_number }}
        </div>

    </div>

</div>

</body>
</html>