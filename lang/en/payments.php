<?php

return [

    // Payment proof upload form (student)
    'upload' => [
        'title' => 'Upload proof of payment',
        'method' => 'Payment method',
        'sender_name' => 'Sender name',
        'sender_hint' => 'As written on the bank or e-wallet account you used.',
        'amount' => 'Amount transferred',
        'amount_hint' => 'Must match the total exactly: :total.',
        'proof' => 'Photo / screenshot of the payment',
        'proof_hint' => 'JPG, PNG, or PDF. Max 2 MB.',
        'submit' => 'Send Proof of Payment',
        'resubmit_title' => 'Your previous payment was rejected',
        'resubmit_text' => 'Admin note:',
    ],

    'submitted' => [
        'title' => 'Proof of payment sent',
        'sent_at' => 'Sent :date',
        'view_proof' => 'View proof',
    ],

    // Admin pages
    'title' => 'Payment Verification',
    'subtitle' => 'Check students\' proof of payment before sessions are confirmed with the tutor.',
    'search_placeholder' => 'Search booking code or student name',
    'tabs' => [
        'pending' => 'To check',
        'verified' => 'Accepted',
        'rejected' => 'Rejected',
        'all' => 'All',
    ],
    'table' => [
        'booking' => 'Booking',
        'student' => 'Student',
        'amount' => 'Amount',
        'method' => 'Method',
        'sent' => 'Sent',
        'status' => 'Status',
    ],
    'review' => 'Check',
    'empty' => [
        'pending' => 'No payments to check',
        'default' => 'No payments here yet',
        'text' => 'Proofs of payment uploaded by students will show up here.',
    ],

    'show' => [
        'title' => 'Payment :code',
        'back' => 'Payment Verification',
        'proof' => 'Proof of payment',
        'open_proof' => 'Open full size',
        'pdf_proof' => 'The proof of payment is a PDF.',
        'payment' => 'Payment details',
        'booking' => 'Booking details',
        'amount_match' => 'Matches the bill',
        'amount_mismatch' => 'Does not match the bill (:total)',
        'bill' => 'Total bill',
        'tutor' => 'Tutor',
        'student' => 'Student',
        'sessions' => 'Sessions',
        'first_session' => 'First session',
        'decision' => 'Decision',
        'decision_hint' => 'Make sure the amount, sender name, and transfer date on the proof are correct.',
        'verified_by' => 'Checked by :name, :date',
        'admin_note' => 'Admin note',
        'history' => 'Payment history for this booking',
        'not_actionable' => 'This booking is already :status, so the payment can no longer be processed.',
    ],

    'approve' => 'Accept Payment',
    'reject' => 'Reject',
    'reject_modal' => [
        'title' => 'Reject this payment?',
        'text' => 'The booking goes back to awaiting payment and the student is asked to upload a new proof of payment.',
        'note' => 'Reason for rejection',
        'note_placeholder' => 'Example: The transfer is Rp50,000 short of the total bill.',
        'confirm' => 'Yes, Reject',
    ],

    'validation' => [
        'amount_mismatch' => 'The amount must match the total bill (:total).',
        'not_payable' => 'This booking is not awaiting payment.',
    ],

    'flash' => [
        'uploaded' => 'Proof of payment sent! An admin will check it soon.',
        'approved' => 'Payment for :code accepted. The sessions are confirmed.',
        'rejected' => 'Payment for :code rejected. The student has been asked to upload again.',
        'not_pending' => 'This payment has already been processed.',
    ],

];
