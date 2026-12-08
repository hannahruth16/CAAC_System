<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>CAAC Training Completed</title>
</head>

<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">

    <div style="max-width: 650px; margin: auto; padding: 25px;">

        <h2 style="color: #245c32;">
            Congratulations! You Have Completed Your Mandatory Training
        </h2>

        <p>Dear {{ ucfirst($applicant_name) }},</p>

        <p>
            Congratulations on completing both the <strong>Agarwood Farming Course (AFC)</strong> 
            and the <strong>Pre-Membership Education Seminar (PMES)</strong> with an assessment 
            score of {{ $earned_points }}/{{ $total_points }}! 
            Your digital Certificate of Completion is attached to this email.
        </p>

        <p>
            You are now eligible to proceed to
            <strong>Step 4: Share Capital Subscription</strong>.
        </p>

        <h3 style="color: #245c32;">
            Step 4: Share Capital Subscription
        </h3>

        <p>
            Please review your subscription details below before proceeding
            with your share capital payment.
        </p>

        <div style="
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
        ">

            <h3 style="color: #245c32; margin-top: 0;">
                Your Subscription Details
            </h3>

            <ul>
                <li>
                    <strong>Member Classification:</strong>
                    {{ $member_classification ?? '' }}
                    <span style="color: #666;">
                        Regular
                    </span>
                </li>

                <li>
                    <strong>Share Type:</strong>
                    {{ $share_type ?? '' }}
                    <span style="color: #666;">
                        Regular
                    </span>
                </li>

                <li>
                    <strong>Par Value:</strong>
                    ₱1,000.00 per share
                </li>

                <li>
                    <strong>Required Initial Subscription:</strong>
                    Minimum of 5 shares (₱5,000.00) up to 20 shares (₱20,000.00)
                </li>
            </ul>

        </div>

        <h3 style="color: #245c32;">
            How to Settle Your Share Subscription
        </h3>

        <p>
            To proceed with your share capital subscription, please follow
            the payment and submission instructions below:
        </p>

        <div style="
            background-color: #f8f8f8;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
        ">

            <strong style="color: #245c32;">
                1. Official Payment Channels
            </strong>

            <p>
                Deposit your payment for your chosen number of shares to:
            </p>

            <ul>
                
                <strong>Cav Nicolas J. Quemado Jr. ’93 (Acting Treasurer)</strong>

                <li>
                    <strong>GCash:</strong>
                    0917-533-1236
                </li>

                <li>
                    <strong>BDO Account:</strong>
                    007270-0010-62 
                </li>

                <li>
                    <strong>MariBank Account:</strong>
                    1683457590
                </li>
            </ul>

            <hr style="border: 0; border-top: 1px solid #ddd;">

            <strong style="color: #245c32;">
                2. Submit Your Proof of Payment
            </strong>

            <p>
                Upload your Official Receipt (OR) or deposit slip on the CAAC System for verification.
            </p>

            <div style="
                background-color: #eaf5ec;
                border-left: 4px solid #245c32;
                padding: 15px;
                margin: 15px 0;
            ">

                <strong>Share Capital Payment Upload:</strong><br>

                <p>
                    To submit your proof of payment, please log in to your
                    CAAC Membership System account and proceed to the
                    Share Capital Subscription section.
                </p>

                <a href="{{ route('login') }}"
                style="
                    display: inline-block;
                    background-color: #245c32;
                    color: #ffffff;
                    padding: 10px 18px;
                    border-radius: 5px;
                    font-weight: bold;
                    text-decoration: none;
                    margin-top: 5px;
                ">
                    Log In to CAAC Membership System
                </a>

            </div>

        </div>

        <h3 style="color: #245c32;">
            Verification and Issuance of Share Certificate
        </h3>

        <p>
            Upon verification by the Acting Treasurer and Cooperative Secretary, 
            your official CAAC Share Certificate will be processed and issued.
        </p>

        <p style="margin-top: 30px;">
            Warm regards,<br>

            <strong>CAAC Secretariat</strong><br>
            Cavaliers Agarwood Agriculture Cooperative (CAAC)
        </p>

        <p style="margin-top: 30px;">
            <strong style="color: #245c32;">
                One Cooperative. One Mission.
                Together We Grow, Together We Prosper.
            </strong>
        </p>

        <hr>

        <small style="color: #777;">
            This is an automated notification from the CAAC Membership
            Management System. Please keep this email for your reference
            throughout your membership onboarding process.
        </small>

    </div>

</body>
</html>