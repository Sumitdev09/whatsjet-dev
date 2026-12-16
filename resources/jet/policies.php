<?php

// The key is a stable public URL. Editing a title must never break shared links.
return [
    'privacy' => [
        'title' => 'Privacy policy', 'icon' => 'shield-check',
        'summary' => 'What information we collect, why we use it and how to exercise your rights.',
        'subject' => 'Privacy request',
        'body' => <<<'TEXT'
## Whose information this covers
We use account, billing and support information to run this service. A business that uses a workspace chooses which customers to contact and what to send. If a business messaged you, contact that business first about its use of your information. We handle its customer data under its instructions and applicable law.

## Information we receive
You provide account details such as your name, email, phone number and business profile. A workspace may contain contact lists, consent records, tags, templates, conversations, attachments, campaign schedules and delivery reports. Connected services may supply WhatsApp business identifiers, message status, login identifiers and payment references. Requests can also generate technical records such as device details, IP addresses, timestamps and error logs.

## How we use information
We use this information to authenticate users, connect business numbers, route messages, display reports, bill subscriptions, answer questions and troubleshoot delivery. We also use relevant records to prevent misuse and meet legal obligations. Where a legal basis is required, we rely on performing a contract, complying with law, consent where required or legitimate interests such as securing the service after considering the impact on individuals.

## Who can receive data
Authorized workspace members can access information according to their role. Hosting, database, email, payment and integration providers process information needed for their functions. Meta and WhatsApp process information required for messaging under their own terms. We may disclose information when lawfully required or to protect people and the service. Providers may process data abroad, subject to the safeguards required by applicable law.

## Retention and security
We consider the account status, business instructions, support needs and applicable recordkeeping periods when deciding how long to keep data. Deleted records can remain in restricted backups until rotation. We may retain specific records for tax, disputes, fraud prevention or legal holds. Limit workspace access and report suspected unauthorized activity promptly.

## Your choices
Depending on applicable law, you may request access, correction, deletion, restriction or a portable copy, object to processing or withdraw consent for future use. Use the privacy request link with your relationship to the workspace. We may verify identity and direct customer requests to the responsible business. You may also complain to your local data protection authority.

## Children and updates
This service is intended for business users. If you believe a child provided personal information without appropriate authorization, please contact us. We publish changes here and provide further notice where required.
TEXT,
    ],
    'terms' => [
        'title' => 'Terms of service', 'icon' => 'file-text',
        'summary' => 'The agreement for operating a business workspace and using the service.',
        'subject' => 'Terms enquiry',
        'body' => <<<'TEXT'
## Accounts and authority
By creating or using a workspace you agree to these terms. You must be able to enter a binding agreement and be authorized to act for your business. Keep registration and billing details accurate. Control access, protect credentials and report suspected misuse.

## What your plan provides
You receive a limited right to use the hosted tools included in your plan during its active term. Usage limits, fees and the billing period appear in the plan or order you accept. An agreed written order governs any conflicting commercial terms, subject to mandatory law.

## Your content and responsibilities
You retain your rights in your content and give us permission to host, transmit and process it as needed to operate the service. Only upload information you are authorized to use. Obtain appropriate permission to contact people, honor opt-outs, follow our messaging rules and comply with applicable law. Keep copies of records your business must retain.

## Third-party connections
A connected WhatsApp Business account and eligible phone number are required for messaging. Meta controls approval, message delivery rules, limits and related fees. Other integrations have their own terms and availability. No particular campaign performance, account approval or uninterrupted delivery is guaranteed.

## Service rights and limits
The software, branding and materials belong to their respective owners. Do not resell access without authorization, interfere with other workspaces, evade limits or use the service unlawfully. We may restrict access to address misuse, security risks, nonpayment or binding legal requirements. Contact support to dispute a restriction.

## Ending service and changes
You may stop renewals under the cancellation policy. Export needed data before closing a workspace. Fees already due and obligations that naturally continue remain in effect. Changes to these terms will be posted here, with notice or consent where required.

## Responsibility and disputes
Each party is responsible for its acts and omissions under applicable law. Please contact support with a description of any dispute and the remedy requested. Nothing here removes non-waivable rights, remedies, liabilities or access to a competent court or regulator.
TEXT,
    ],
    'payments' => [
        'title' => 'Payments and billing', 'icon' => 'credit-card',
        'summary' => 'How plan prices, recurring charges, taxes and WhatsApp fees work.',
        'subject' => 'Billing or invoice enquiry',
        'body' => <<<'TEXT'
## Before paying
Review the selected plan, usage limits, currency, billing period, applicable tax and total amount on the checkout page or invoice. If any detail is unclear, contact us before paying. Sending a plan enquiry does not start a subscription or authorize a charge.

## Payment methods
Available methods depend on your workspace and the checkout options displayed. Use only a payment method you are authorized to use. Complete card or bank authorization through the indicated provider. For a manual transfer, follow the invoice instructions and keep the transaction reference. Never send a password, verification code or full payment card number to support.

## Renewals and changes
When you authorize recurring billing, the subscription renews at the stated interval until cancelled under the applicable order terms. A one-time payment covers the stated period. Review any new price, credit or effective date shown before changing plans. Ask support if the amount differs from the quote you accepted.

## Separate charges
Meta or another provider may separately charge for WhatsApp conversations, templates or other services. These charges are governed by the provider’s rates and your agreement with it. Your bank may also charge currency conversion or transaction fees.

## Failed payments and receipts
An unpaid or unverified order may delay activation or interrupt paid features. If your bank shows a debit but the plan has not changed, check whether the payment is pending and contact support before retrying. Include the date, amount, currency and transaction reference to request a receipt or report an error.
TEXT,
    ],
    'refunds' => [
        'title' => 'Refunds and cancellations', 'icon' => 'history',
        'summary' => 'How to stop future billing, report a charge and request a refund.',
        'subject' => 'Refund or cancellation request',
        'body' => <<<'TEXT'
## Cancel a subscription
The workspace owner can use the cancellation control in the subscription area where available. Otherwise send a cancellation request from the account email using the link below. Identify the workspace and plan, and say whether you want to stop the next renewal. Keep your confirmation and check the effective date. Removing the app or signing out does not cancel billing.

## When to request a refund
Contact us promptly if you see a duplicate or incorrect charge, paid access was not delivered, a renewal went through after an effective cancellation or you believe a legal refund right applies. For suspected unauthorized payments, also contact your bank or payment provider promptly.

## What to include
Provide the workspace name, billing email, amount, currency, payment date, transaction reference and a short explanation. Mask sensitive details in any evidence. We may ask for verification before changing a subscription or releasing funds.

## How requests are decided
We review payment records, the order terms, service availability, cancellation timing and applicable law. We will explain the outcome and any remedy. Cancelling future renewals does not itself determine eligibility for a refund for a period already billed. Mandatory withdrawal, cancellation and refund rights are preserved.

## Receiving a refund
Approved refunds are normally returned through the original payment method where supported. Bank and processor posting times vary. Ask for a reference if an approved refund has not appeared. Contact the charging provider about fees billed separately by Meta or another third party.
TEXT,
    ],
    'delivery' => [
        'title' => 'Digital delivery', 'icon' => 'globe',
        'summary' => 'When workspace access starts and what to do if activation is delayed.',
        'subject' => 'Activation or delivery help',
        'body' => <<<'TEXT'
## Delivery method
This is a hosted digital service. Access is provided through a workspace in your browser. There is no parcel, shipping fee or physical delivery address required for the software.

## Activation
After registration, complete any required account verification. Paid features depend on successful payment confirmation and, for manual payments, verification of the payment reference. Check your subscription area for the active plan and any start or end date shown on your order.

## Connecting WhatsApp
Workspace activation is separate from connecting a number. Your business needs an eligible WhatsApp Business account and number. Meta may review a business, number or template before messaging is available, and may apply sending limits.

## Missing access
Confirm that you signed in to the workspace that placed the order. Check your payment status and email, including the spam folder. If the order was confirmed but access is missing, share your workspace, order reference and a description of the problem. You may also request a review under our refund policy.
TEXT,
    ],
    'cookies' => [
        'title' => 'Cookie policy', 'icon' => 'sliders-horizontal',
        'summary' => 'Which browser features the site uses and how to change your preferences.',
        'subject' => 'Cookie enquiry',
        'body' => <<<'TEXT'
## Essential storage
The site uses session cookies to keep requests linked to your visit, maintain account access and protect form submissions. A security token helps prevent unauthorized requests. The sign-in page may offer a longer-lived remember-me cookie when you choose it. Signing out and clearing site data can end a remembered session.

## Optional preferences
The browser can remember the billing period you last viewed and whether you expanded the desktop sidebar. These preferences are off by default. Enabling them stores those choices on this device. Your choice about optional preferences is itself stored locally so we can respect it. Optional storage does not change your subscription or account permissions.

## Duration and controls
Session duration depends on account and server settings. Local preferences persist until you change them or clear site data. Choose Essential only to clear the saved billing view and sidebar setting. Browser privacy settings can block or delete cookies and local storage. Blocking necessary cookies may prevent sign-in or form submission.

## Other providers
Payment, social login and verification services may use their own cookies when you use those features. Their privacy notices describe their storage. The controls below apply to this site’s optional interface preferences on this browser.
TEXT,
    ],
    'messaging' => [
        'title' => 'Acceptable use and messaging', 'icon' => 'message-circle',
        'summary' => 'Consent, message content, opt-outs and fair use of WhatsApp.',
        'subject' => 'Report unwanted messaging',
        'body' => <<<'TEXT'
## Ask first
Contact people only with appropriate permission and a lawful basis. Identify your business and explain what the recipient is agreeing to. Keep a record of the source, scope and date of permission. A purchase or an existing phone number alone does not establish marketing permission.

## Send relevant messages
Follow current WhatsApp Business Messaging and Commerce policies, applicable privacy and marketing rules, and any restrictions in the recipient’s market. Use approved message templates when required. Keep prices, links, sender identity and promotional conditions accurate. Review automated replies and provide a path to human support.

## Respect a change of mind
Give people a clear way to stop promotional messages. Honor opt-outs promptly, including requests received outside WhatsApp, and check suppression records before scheduling a campaign. Do not add a person back without fresh permission.

## Prohibited uses
Do not send unsolicited bulk messages, use scraped or purchased contact lists without valid permission, impersonate others, deceive recipients or promote unlawful or prohibited goods. Do not collect passwords, one-time codes or complete payment credentials through chat. Do not evade platform restrictions or interfere with the service.

## Reports and enforcement
Report unwanted messages with the sender, date and enough context to identify the issue. Redact unrelated personal details. We may investigate and restrict sending or suspend access for violations. Meta may take separate action under its policies.
TEXT,
    ],
    'deletion' => [
        'title' => 'Data deletion', 'icon' => 'contact-round',
        'summary' => 'How to request removal of your account, connected account data or contact records.',
        'subject' => 'Data deletion request',
        'body' => <<<'TEXT'
## If a business messaged you
Ask that business to stop messaging you or delete your customer record. Tell it the number used and the type of record involved. For help identifying a workspace, use the request link below. You can also block or report the sender in WhatsApp.

## If you own a workspace
Export information you need and review recurring billing separately. Contact us from the registered account email. Identify your workspace and specify whether the request covers one user, one integration or the entire workspace. Removing a workspace can affect other team members and may be irreversible.

## Connected accounts
To stop future access, revoke the connection in the relevant provider’s account settings where available. For a Facebook or Meta connection, review Apps and Websites or Business Integrations. Revoking access alone may leave previously received data. Identify the connection in your deletion request so those records can be reviewed.

## Verification and completion
We may ask you to confirm your identity or authority. Never send login credentials, API tokens or verification codes. We will respond under applicable deadlines and explain any information we must retain for security, disputes, financial records or law. Backup copies may remain until their scheduled rotation. Copies held independently by recipients or external providers are subject to their own controls.
TEXT,
    ],
    'support' => [
        'title' => 'Contact and complaints', 'icon' => 'headset',
        'summary' => 'Help with your account, a privacy concern or a billing dispute.',
        'subject' => 'Support or grievance',
        'body' => <<<'TEXT'
## Getting help
Use the contact form below to reach the service team. Include your name, a reply email, your workspace if applicable, the relevant dates and the outcome you want. For a complaint, mark the subject as a complaint and include any earlier reference.

## Billing and privacy
For a payment issue, provide a transaction reference and the amount. For privacy matters, identify the relevant account or business and the action you want taken. Avoid including full customer lists, sensitive documents, passwords, authentication codes or complete payment information.

## Follow-up and escalation
We may request limited information to locate the issue and confirm who can act on the account. If you disagree with a response, ask for a further review and explain what remains unresolved. Where applicable, you can also contact a consumer or data protection authority or seek another remedy available by law.
TEXT,
    ],
];
