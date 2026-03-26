<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class TestReadmeSheet implements FromArray, WithTitle
{
    public function array(): array
    {
        return [
            ['განყოფილება', 'აღწერა'],
            [],
            ['პაროლები', 'ბაზაში პაროლი ინახება bcrypt hash-ით — რეალური პაროლი ექსელიდან ვერ იკითხება.'],
            [],
            ['DatabaseSeeder', 'თუ მონაცემები შექმნილია `php artisan db:seed` / DatabaseSeeder-ით, ყველა ასეთი მომხმარებლის ტესტის პაროლია სიტყვა: password'],
            [],
            ['მაგალითები (სიდერი)', 'admin@autohub.ge — super_admin | mod@autohub.ge — moderator | admin@{კომპანიის-slug}.hub.test — company_admin'],
            [],
            ['შენიშვნა', 'თუ იუზერის პაროლი შეცვლილია ან რეგისტრაციით შეიქმნა, სვეტი „ტესტის პაროლი (სიდერი)“ შეიძლება აღარ შეესაბამებოდეს რეალობას — გამოიყენეთ პაროლის აღდგენა ან ადმინიდან რედაქტირება.'],
            [],
            ['ავტომობილები', 'სვეტი „company_ids (ინციდენტებით)“ აჩვენებს რომელ კომპანიებს აქვთ ამ ავტოზე ინციდენტის ჩანაწერი (ძებნის/რეპორტის ტესტისთვის).'],
        ];
    }

    public function title(): string
    {
        return 'README';
    }
}
