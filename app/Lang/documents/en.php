<?php
/** Hujjatlarning inglizcha matni. Tuzilishi va bandlar soni ru.php bilan bir xil. */
return [
    'country' => 'Republic of Uzbekistan',
    'inn' => 'Taxpayer ID (STIR)',
    'account' => 'Account',
    'mfo' => 'Bank code (MFO)',
    'phone' => 'Phone',
    'director' => 'Director',
    'signature' => 'signature',
    'stamp' => 'Stamp',

    'attorney' => [
        'title' => 'LETTER OF ATTORNEY',
        'text' => [
            'This letter of attorney is given to <b>{driver_name}</b>, passport No. <b>{passport_number}</b>, issued by the {passport_issuer} on {passport_date}, residing at the following address: {driver_address}. By this power of attorney the holder is a representative of the Association of International Road Carriers of Uzbekistan, «{company_name}», and carries out road transport under the TIR system.',
            'Please note that the representative is entitled to hand over the cargo at the warehouse.',
        ],
        'driver_sign' => 'Signature of citizen',
        'head_sign' => 'The head of «{company_name}»',
        'valid' => 'Valid until {valid_until}',
    ],

    'attestation' => [
        'title' => 'ATTESTATION OF ACTIVITIES',
        'regulation' => '(Regulation (EC) 561/2006 or the AETR)',
        'notes' => [
            'To be filled in by typing in Latin characters and signed before a journey',
            'To be kept with the original control device records wherever they are required to be kept',
            'False attestations constitute an infringement',
        ],
        'part' => 'Part to be filled in by the undertaking',
        'undersigned' => 'I, the undersigned',
        'declare' => 'Declare that the driver',
        'position' => 'Director',
        'fields' => [
            1 => 'Name of the undertaking',
            2 => 'Street address, postal code, city, country',
            3 => 'Telephone number (including international prefix)',
            4 => 'Fax number (including international prefix)',
            5 => 'E-mail address',
            6 => 'Name and first name',
            7 => 'Position in the undertaking',
            8 => 'Name and first name',
            9 => 'Date of birth (day/month/year)',
            10 => 'Driving licence or identity card or passport number',
            11 => 'Who has started to work at the undertaking on (day/month/year)',
            12 => 'For the period: from (hour/day/month/year)',
            13 => 'To (hour/day/month/year)',
            14 => 'Was on sick leave',
            15 => 'Was on annual leave',
            16 => 'Was on leave or rest',
            17 => 'Drove a vehicle exempted from the scope of Regulation (EC) 561/2006 or the AETR',
            18 => 'Performed other work than driving',
            19 => 'Was available',
            20 => 'Place',
            21 => 'I, the driver, confirm that I have not been driving a vehicle falling under the scope of Regulation (EC) 561/2006 or the AETR during the period mentioned above',
            22 => 'Place',
        ],
        'date' => 'Date',
        'signature' => 'Signature',
        'driver_signature' => 'Signature of the driver',
    ],

    'preamble' => '«{company_name}», hereinafter referred to as the "{company_role}", represented by its director {director}, acting under the Charter, on the one part, and citizen {driver_name}, residing at: {driver_address}, hereinafter referred to as the "{driver_role}", on the other part, have concluded this agreement as follows.',
    'parties' => 'LEGAL ADDRESSES AND SIGNATURES OF THE PARTIES',
    'address' => 'Address',
    'passport' => 'Passport',
    'issued' => 'issued by the',

    'labor' => [
        'title' => 'EMPLOYMENT CONTRACT No. {number}',
        'company_role' => 'COMPANY',
        'driver_role' => 'DRIVER-LESSEE',
        'preamble_title' => 'I. GENERAL PROVISIONS',
        'sections' => [
            ['II. OBLIGATIONS OF THE PARTIES', [
                ['2.1. The Company undertakes to:', [
                    'provide the Driver-Lessee with the documents required for the international carriage of goods and for driving vehicles to their destination (TIR carnet, CMR consignment note, waybill) and with the information concerning the carriage;',
                    'render other services within its statutory activities at the request of the Driver-Lessee;',
                    'pay the Driver-Lessee monthly or for each carriage on a contractual basis, depending on the distance and the specific conditions;',
                    'authorise the Driver-Lessee to purchase a vehicle in other states and drive it from there;',
                    'issue the Driver-Lessee a power of attorney for the use of the TIR carnet.',
                ]],
                ['2.2. The Driver-Lessee undertakes to:', [
                    'use the TIR carnet and the accompanying documents strictly for their intended purpose and not pass them to third parties;',
                    'ensure the safety of the cargo, the TIR carnet and the documents;',
                    'check that the customs authorities correctly complete all details of the TIR carnet, that the stamp is affixed and that the tear-off sheets are processed;',
                    'return the TIR carnet and the documents to the Company in due time, within two weeks after the end of the trip.',
                ]],
                ['2.3. The Driver-Lessee is prohibited from carrying alcohol and tobacco products, except beer, wine and tobacco. In the event of a breach of this prohibition, a road accident or loss of the cargo carried, the Driver-Lessee is fully liable for the damage.', []],
            ]],
            ['III. RIGHTS OF THE PARTIES', [
                ['3.1. The Company has the right to:', [
                    'remove from work a Driver-Lessee who has breached the obligations under the TIR system (violation of customs rules, loss of the carnet, its transfer to a third party, etc.);',
                    'refuse to issue a TIR carnet if there are doubts about the integrity of the Driver-Lessee.',
                ]],
                ['3.2. The Driver-Lessee has the right to refuse a carriage if it threatens life, health or road safety.', []],
            ]],
            ['IV. TERM OF THE CONTRACT', [
                ['4.1. The contract enters into force upon signing, is valid for the term of the licence and may be terminated early on the written application of either party after the Driver-Lessee has handed over all documents accepted for carriage (TIR carnets, CMR, power of attorney, customs cargo declaration, waybills, etc.).', []],
                ['4.2. The contract is valid until {valid_until}.', []],
            ]],
        ],
    ],

    'lease' => [
        'title' => 'VEHICLE LEASE AGREEMENT No. {number}',
        'company_role' => 'COMPANY',
        'driver_role' => 'DRIVER-LESSEE',
        'preamble_title' => '',
        'sections' => [
            ['1. SUBJECT OF THE AGREEMENT', [
                ['1.1. The Company transfers and the Driver-Lessee accepts for temporary use:', [
                    'truck tractor, make <b>{tractor_model}</b>, registration number <b>{tractor_plate}</b>;',
                    'trailer (semi-trailer): {trailer}.',
                ]],
                ['1.2. The vehicles are handed over within one day after the signing of the agreement under an acceptance certificate.', []],
                ['1.3. The agreement is concluded for the period from {contract_date} to {valid_until}.', []],
            ]],
            ['2. OBLIGATIONS OF THE PARTIES', [
                ['2.1. The Company shall:', [
                    'assist the Driver-Lessee in training and in obtaining a certificate of professional competence;',
                    'carry out a pre-trip technical inspection of the vehicle;',
                    'carry out a pre-trip medical examination of the Driver-Lessee;',
                    'provide the Driver-Lessee with documents (licence, waybill, TIR carnet, etc.);',
                    'render paid technical assistance in the repair and maintenance of the vehicle.',
                ]],
                ['2.2. The Driver-Lessee shall:', [
                    'observe the internal rules established by the Charter of the Company;',
                    'keep the vehicle in good technical order;',
                    'hold a driving licence of the appropriate category;',
                    'carry cargo independently, observing the traffic and fire safety rules;',
                    'bear liability for road accidents under the law of the country where they occurred;',
                    'not export from or import into the Republic of Uzbekistan any goods or cargo prohibited by the legislation of the Republic of Uzbekistan and the rules of international law;',
                    'pay the rent of {rent_amount} ({rent_words}) soums monthly, by the 30th day, to the cash desk or the bank account of the lessor;',
                    'carry cargo abroad only with an international licence, a customs declaration and the other required documents;',
                    'register with the tax inspectorate at the place of residence and independently pay the fixed tax on individuals under the tax legislation of the Republic of Uzbekistan;',
                    'return the vehicle in good order under a certificate at the end of the term of the agreement.',
                ]],
            ]],
            ['3. LIABILITY OF THE PARTIES', [
                ['3.1. The Company is not liable to the tax authorities for the Driver-Lessee\'s failure to pay taxes on income from carriage.', []],
                ['3.2. The Driver-Lessee bears full personal liability to the tax authorities for the non-payment of taxes on income from carriage.', []],
                ['3.3. The Company is not liable if the Driver-Lessee causes a road accident, nor for damage to or loss of the cargo.', []],
                ['3.4. Disputes are settled by mutual consent of the parties.', []],
                ['3.5. If no consent is reached, the dispute is referred to the economic court.', []],
            ]],
            ['4. TERM AND TERMINATION OF THE AGREEMENT', [
                ['4.1. The lessor may change the amount of the rent by giving one month\'s written notice.', []],
                ['4.2. The agreement is valid from the moment of signing until the end of the term stated in clause 1.3.', []],
                ['4.3. The Driver-Lessee may terminate the agreement by giving one month\'s written notice.', []],
                ['4.4. If the terms of the agreement are breached, it may be terminated unilaterally.', []],
            ]],
        ],
    ],
    'trailer' => 'make <b>{trailer_model}</b>, registration number <b>{trailer_plate}</b>',
    'no_trailer' => 'not transferred',
];
