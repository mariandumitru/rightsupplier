<?php

namespace App\Services\Mail;

interface MailServiceInterface
{
    public const string WELCOME_TEMPLATE               = 'welcome';
    public const string COMPANY_DETAILS_BONUS_TEMPLATE = 'company_details_bonus';
    public const string NEW_LEAD_TEMPLATE              = 'new_lead';
    public const string PAYMENT_SUCCESS_TEMPLATE       = 'mail.payment_success';
    public const string PENDING_OFFER_CREATED          = 'pending_offer_created';
    public const string ADD_DEMAND_REMINDER            = 'mail.add_demand_reminder';

    public const string CONTACT_MESSAGE_RECEIVED    = 'mail.admin.contact_message_received';
    public const string NEW_USER                    = 'mail.admin.new_user';
    public const string PENDING_SUBCATEGORY_CREATED = 'mail.admin.pending_subcategory_created';
    public const string NEW_DEMAND                  = 'mail.admin.new_demand';
    public const string INVOICE_CREATED             = 'mail.admin.invoice_created';

    public function getValidatedEmails(array $validated): array;

    public function getMessage(array $data): string;
}
