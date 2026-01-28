@extends('layouts.app')

@section('title', 'Data Privacy Policy')

@section('content')
<br>
<div class="container privacy-policy-container">
    <h1 class="policy-heading-primary">Data Privacy Notice for TUP Saliksik</h1>
    <h2 class="policy-heading-secondary">Research Monitoring and Management System</h2>

    <p class="policy-effective-date"><strong>Effective Date:</strong> December 12, 2025</p>

    <p class="policy-intro">
        The TUP Saliksik: Research Monitoring and Management System is committed to protecting the privacy and personal data of its users, who are primarily faculty members, research coordinators, and staff of the Technological University of the Philippines (TUP). This statement outlines how the system collects, uses, stores, and protects the personal and research data submitted through the platform under the Republic Act No. 10173 or the Data Privacy Act of 2012.
    </p>

    <hr class="policy-divider">

    <h3 class="policy-heading-tertiary">1. Data Controller</h3>
    <p class="policy-content">The Technological University of the Philippines (TUP), through its University Research and Development Services (URDS), is the Data Controller responsible for the processing of personal data within the TUP Saliksik System.</p>

    <h3 class="policy-heading-tertiary">2. Information Collected</h3>
    <p class="policy-content">The TUP Saliksik System collects information necessary to fulfill its mandate of streamlining the entire research procedure, from proposal submission to review, monitoring, and reporting.</p>

    <h4 class="policy-heading-quaternary">A. Personal Information (Identifiable Data)</h4>
    <p class="policy-content">This data is collected upon user registration, account creation, and submission of research documents:</p>
    <ul class="policy-list">
        <li><strong>Identity Data:</strong> Full Name.</li>
        <li><strong>Contact Data:</strong> TUP Email address.</li>
        <li><strong>Affiliation Data:</strong> Department, College, or Office within TUP.</li>
        <li><strong>Credentials Data:</strong> Login details (email, encrypted password).</li>
    </ul>

    <h4 class="policy-heading-quaternary">B. Research and Project Data (Non-Personal in Context)</h4>
    <p class="policy-content">This data is collected as part of the system's core function:</p>
    <ul class="policy-list">
        <li>Research Proposals, including Titles, Abstracts, and Objectives.</li>
        <li>Research Files and Attachments (e.g., proposals, reports).</li>
        <li>Progress Reports and Final Research Outputs.</li>
        <li>Reviewer Comments and Evaluation Scores.</li>
        <li>Funding details and monitoring data.</li>
        <li>Metadata related to research submissions (e.g., submission dates, version history).</li>
    </ul>

    <h3 class="policy-heading-tertiary">3. Purpose of Data Collection</h3>
    <p class="policy-content">The personal and research data collected is used solely for the legitimate function of the TUP Saliksik System, which includes:</p>
    <ul class="policy-list">
        <li><strong>User Authentication:</strong> To verify user identity and manage secure access to the System.</li>
        <li><strong>Research Management:</strong> To facilitate the submission, review, monitoring, tracking, and reporting of TUP research projects by URDS.</li>
        <li><strong>Communication:</strong> To send notifications, updates, and feedback related to research submissions and the system itself.</li>
        <li><strong>Compliance and Auditing:</strong> To maintain accurate records for institutional compliance, academic audit, and strategic planning.</li>
        <li><strong>System Improvement:</strong> To analyze usage patterns for system maintenance and enhancement.</li>
    </ul>

    <h3 class="policy-heading-tertiary">4. Legal Basis for Processing</h3>
    <p class="policy-content">The processing of personal data is necessary for the performance of the University's public function and the fulfillment of its mandate to monitor and manage academic research, as mandated by relevant laws and TUP policies. The processing of research data is necessary for legitimate interests pursued by TUP for academic excellence and administrative efficiency.</p>

    <h3 class="policy-heading-tertiary">5. Data Storage and Protection</h3>
    <ul class="policy-list">
        <li><strong>Storage Location:</strong> All data is stored on secure servers managed by TUP or its authorized service providers.</li>
        <li><strong>Security Measures:</strong> The System employs organizational, physical, and technical security measures designed to protect data against unauthorized access, disclosure, alteration, and destruction. This includes, but is not limited to, data encryption, access controls, and regular security audits.</li>
        <li><strong>Retention:</strong> Personal and research data will be retained for as long as necessary to fulfill the purposes for which it was collected, or as required by TUP's record retention policies and applicable law.</li>
    </ul>

    <h3 class="policy-heading-tertiary">6. Disclosure and Sharing of Information</h3>
    <p class="policy-content">Data will be shared only on a need-to-know basis and strictly for the purposes outlined in this statement. Recipients may include:</p>
    <ul class="policy-list">
        <li>URDS Personnel: For research monitoring, management, and administrative purposes.</li>
        <li>Authorized Reviewers and Evaluators: For the assessment of research proposals and outputs.</li>
        <li>TUP Administrators and Officials: For reporting, decision-making, and strategic planning.</li>
    </ul>
    <p class="policy-content">The System will not sell, rent, or trade your personal data to any third party. Disclosure to external parties will only occur if required by law or with the express written consent of the individual data subject.</p>

    <h3 class="policy-heading-tertiary">7. Data Subject Rights</h3>
    <p class="policy-content">As a data subject under the Data Privacy Act of 2012, you have the right to:</p>
    <ul class="policy-list">
        <li>Be informed of the processing of your personal data.</li>
        <li>Access your personal data.</li>
        <li>Object to the processing of your personal data.</li>
        <li>Request correction of your inaccurate personal data.</li>
        <li>Request the erasure or blocking of your personal data (subject to TUP's legal obligations).</li>
        <li>Lodge a complaint.</li>
    </ul>

    <h3 class="policy-heading-tertiary">8. Contact Information</h3>
    <p class="policy-content">For any questions or concerns regarding this Privacy Statement or the processing of your data, you may contact:</p>
    <blockquote class="contact-blockquote">
        <p><strong>[URDS Office Contact Details]</strong></p>
        <p><strong>Email:</strong> [Insert URDS Email Address]</p>
        <p><strong>Telephone:</strong> [Insert URDS Telephone Number]</p>
        <p><strong>Address:</strong> [TUP URDS Office Address]</p>
    </blockquote>

</div>

@endsection