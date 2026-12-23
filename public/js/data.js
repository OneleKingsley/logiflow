/* ============================================================
   LMS — Mock data layer (localStorage-backed, no backend)
   ============================================================ */

(function (global) {
  'use strict';

  const DB_KEY = 'lms_db_v2';
  const AUTH_KEY = 'lms_auth_v1';

  /* ---------------- helpers ---------------- */

  function uid(prefix) {
    return (prefix || 'id') + '_' + Math.random().toString(36).slice(2, 10) + Date.now().toString(36).slice(-4);
  }

  function daysAgo(n, hourOffset) {
    const d = new Date();
    d.setDate(d.getDate() - n);
    d.setHours(8 + (hourOffset || 0), 12, 0, 0);
    return d.toISOString();
  }

  function daysAhead(n) {
    const d = new Date();
    d.setDate(d.getDate() + n);
    d.setHours(10, 0, 0, 0);
    return d.toISOString();
  }

  function isoDate(d) {
    return new Date(d).toISOString().slice(0, 10);
  }

  function naira(n) {
    return '₦' + Number(n).toLocaleString('en-NG');
  }

  /* ---------------- seed data ---------------- */

  function buildSeed() {
    const now = new Date().toISOString();

    const companies = [
      {
        id: 'cmp_swift', business_name: 'LogiFlow Express', legal_name: 'LogiFlow Express Logistics Ltd',
        email: 'ops@logiflow.ng', phone: '+234 803 111 2222', address: '14 Admiralty Way, Lekki, Lagos',
        support_email: 'support@logiflow.ng', sender_id: 'LOGIFLOW', sender_id_status: 'approved',
        status: 'active', plan_id: 'plan_growth', created_at: daysAgo(210), updated_at: daysAgo(2),
        subscribers: 6, active_deliveries: 12, otp_verified: true,
        reconciliation: {
          enabled: true,
          statuses: { pending: 3, remitted: 2, reconciled: 41, not_required: 8 },
          expected_naira: 986500, collected_naira: 724300,
          history: [
            { delivery_ref: 'LFX-20260612-0041', rider: 'Chinedu Eze', amount: 12500, status: 'reconciled', at: daysAgo(9) },
            { delivery_ref: 'LFX-20260615-0047', rider: 'Bola Adebayo', amount: 28000, status: 'reconciled', at: daysAgo(6) },
            { delivery_ref: 'LFX-20260618-0052', rider: 'Chinedu Eze', amount: 18500, status: 'reconciled', at: daysAgo(3) },
            { delivery_ref: 'LFX-20260621-0059', rider: 'Tunde Okafor', amount: 42000, status: 'reconciled', at: daysAgo(1) },
            { delivery_ref: 'LFX-20260624-0063', rider: 'Bola Adebayo', amount: 9500, status: 'remitted', at: daysAgo(0) },
          ],
          reminders_sent: 2,
        },
      },
      {
        id: 'cmp_horizon', business_name: 'Horizon Express', legal_name: 'Horizon Express Nigeria Plc',
        email: 'hello@horizonexpress.ng', phone: '+234 809 555 7788', address: '23 Adeola Odeku, Victoria Island, Lagos',
        support_email: 'care@horizonexpress.ng', sender_id: 'HORIZON', sender_id_status: 'pending',
        status: 'active', plan_id: 'plan_pro', created_at: daysAgo(140), updated_at: daysAgo(4),
        subscribers: 4, active_deliveries: 8, otp_verified: true,
        reconciliation: {
          enabled: true,
          statuses: { pending: 1, remitted: 1, reconciled: 22, not_required: 3 },
          expected_naira: 412000, collected_naira: 388500,
          history: [
            { delivery_ref: 'HRE-20260610-0012', rider: 'Musa Abdullahi', amount: 6500, status: 'reconciled', at: daysAgo(11) },
            { delivery_ref: 'HRE-20260619-0031', rider: 'Ifeoma Nwosu', amount: 32000, status: 'remitted', at: daysAgo(2) },
          ],
          reminders_sent: 1,
        },
      },
      {
        id: 'cmp_naija', business_name: 'NaijaCargo', legal_name: null,
        email: 'ops@naijacargo.com', phone: '+234 802 333 4444', address: 'Plot 5, Industrial Area, Kano',
        support_email: null, sender_id: null, sender_id_status: 'pending',
        status: 'active', plan_id: 'plan_starter', created_at: daysAgo(35), updated_at: daysAgo(10),
        subscribers: 1, active_deliveries: 2, otp_verified: false,
        reconciliation: { enabled: false, statuses: { pending: 0, remitted: 0, reconciled: 0, not_required: 0 }, expected_naira: 0, collected_naira: 0, history: [], reminders_sent: 0 },
      },
    ];

    const users = [
      { id: 'usr_admin', tenant_id: null, full_name: 'Amara Okafor', email: 'admin@logiflow.ng', phone: '+234 901 000 1111', role: 'platform_admin', status: 'active', created_at: daysAgo(400), last_login_at: daysAgo(0, -1) },
      { id: 'usr_owner', tenant_id: 'cmp_swift', full_name: 'Tunde Adebayo', email: 'owner@logiflow.ng', phone: '+234 803 555 6666', role: 'company_owner', status: 'active', created_at: daysAgo(210), last_login_at: daysAgo(0, -3) },
      { id: 'usr_dispatch', tenant_id: 'cmp_swift', full_name: 'Grace Mensah', email: 'dispatch@logiflow.ng', phone: '+234 803 555 7777', role: 'dispatcher', status: 'active', created_at: daysAgo(200), last_login_at: daysAgo(1) },
      { id: 'usr_rider1', tenant_id: 'cmp_swift', full_name: 'Chinedu Eze', email: 'rider1@logiflow.ng', phone: '+234 803 555 8888', role: 'rider', status: 'active', created_at: daysAgo(180), last_login_at: daysAgo(0, -1) },
      { id: 'usr_rider2', tenant_id: 'cmp_swift', full_name: 'Bola Adebayo', email: 'rider2@logiflow.ng', phone: '+234 803 555 9999', role: 'rider', status: 'active', created_at: daysAgo(150), last_login_at: daysAgo(2) },
    ];

    const customers = [
      { id: 'cus_1', tenant_id: 'cmp_swift', name: 'Kunle Adeyemi', phone: '+234 810 222 1111', email: 'kunle.a@example.com', address: '7 Ocean Road, Lekki Phase 1, Lagos', notes: 'Prefers morning deliveries', created_at: daysAgo(200) },
      { id: 'cus_2', tenant_id: 'cmp_swift', name: 'Ngozi Okeke', phone: '+234 805 333 2222', email: null, address: '15 Allen Avenue, Ikeja, Lagos', notes: null, created_at: daysAgo(180) },
      { id: 'cus_3', tenant_id: 'cmp_swift', name: 'Ibrahim Musa', phone: '+234 806 444 3333', email: 'ibrahim.m@example.com', address: '3 Gana Street, Abuja', notes: 'Corporate account', created_at: daysAgo(120) },
      { id: 'cus_4', tenant_id: 'cmp_swift', name: 'Fatima Bello', phone: '+234 807 555 4444', email: 'fatima.b@example.com', address: '88 Adeniran Ogunsanya, Mushin, Lagos', notes: null, created_at: daysAgo(90) },
      { id: 'cus_5', tenant_id: 'cmp_swift', name: 'Tunde Bakare', phone: '+234 808 666 5555', email: null, address: '22 Adeola Odeku, VI, Lagos', notes: 'High-value packages', created_at: daysAgo(60) },
    ];

    const riders = [
      { id: 'rid_1', tenant_id: 'cmp_swift', user_id: 'usr_rider1', full_name: 'Chinedu Eze', phone: '+234 803 555 8888', status: 'active', assigned_count: 2, completed_total: 148, otp_rate: 96, created_at: daysAgo(180) },
      { id: 'rid_2', tenant_id: 'cmp_swift', user_id: 'usr_rider2', full_name: 'Bola Adebayo', phone: '+234 803 555 9999', status: 'active', assigned_count: 1, completed_total: 97, otp_rate: 91, created_at: daysAgo(150) },
      { id: 'rid_3', tenant_id: 'cmp_swift', user_id: null, full_name: 'Musa Abdullahi', phone: '+234 809 111 0001', status: 'active', assigned_count: 0, completed_total: 64, otp_rate: 88, created_at: daysAgo(100) },
      { id: 'rid_4', tenant_id: 'cmp_swift', user_id: null, full_name: 'Ifeoma Nwosu', phone: '+234 809 111 0002', status: 'suspended', assigned_count: 0, completed_total: 41, otp_rate: 74, created_at: daysAgo(80) },
    ];

    /* Deliveries — status mix: 6 active (2 in_transit with OTPs), 6 delivered, 1 failed */
    const ref = (p, day, seq) => `${p}-${isoDate(daysAgo(day)).replace(/-/g, '')}-${seq}`;
    const deliveries = [
      {
        id: 'dlv_1', tenant_id: 'cmp_swift', tracking_reference: ref('LFX', 1, '0066'),
        sender_name: 'LogiFlow Warehouse', sender_phone: '+234 803 555 1111',
        receiver_name: 'Kunle Adeyemi', receiver_phone: '+234 810 222 1111',
        pickup_address: '14 Admiralty Way, Lekki, Lagos', delivery_address: '7 Ocean Road, Lekki Phase 1, Lagos',
        package_description: 'Original sneakers (41EU)', package_value: 65000, delivery_fee: 3500,
        amount_to_collect: 68500, payment_status: 'paid', payment_method: 'bank_transfer',
        assigned_rider_id: 'rid_1', status: 'in_transit',
        otp: { code: '4731', expires_at: new Date(Date.now() + 12 * 60000).toISOString(), attempts: 0, max_attempts: 5, status: 'active' },
        scheduled_date: isoDate(daysAgo(0)),
        events: [
          { at: daysAgo(1, 2), type: 'created', by: 'Grace Mensah (Dispatcher)' },
          { at: daysAgo(1, 3), type: 'assigned', by: 'Grace Mensah (Dispatcher)', note: 'Assigned to Chinedu Eze' },
          { at: daysAgo(0, 1), type: 'in_transit', by: 'Chinedu Eze (Rider)', note: 'Picked up at warehouse' },
        ],
        created_at: daysAgo(1), updated_at: daysAgo(0),
      },
      {
        id: 'dlv_2', tenant_id: 'cmp_swift', tracking_reference: ref('LFX', 1, '0067'),
        sender_name: 'LogiFlow Warehouse', sender_phone: '+234 803 555 1111',
        receiver_name: 'Ngozi Okeke', receiver_phone: '+234 805 333 2222',
        pickup_address: '14 Admiralty Way, Lekki, Lagos', delivery_address: '15 Allen Avenue, Ikeja, Lagos',
        package_description: 'Birthday gift box', package_value: 32000, delivery_fee: 2500,
        amount_to_collect: 0, payment_status: 'paid', payment_method: 'prepaid',
        assigned_rider_id: 'rid_2', status: 'in_transit',
        otp: { code: '8092', expires_at: new Date(Date.now() + 9 * 60000).toISOString(), attempts: 1, max_attempts: 5, status: 'active' },
        scheduled_date: isoDate(daysAgo(0)),
        events: [
          { at: daysAgo(1, 2), type: 'created', by: 'Tunde Adebayo (Owner)' },
          { at: daysAgo(1, 4), type: 'assigned', by: 'Grace Mensah (Dispatcher)', note: 'Assigned to Bola Adebayo' },
          { at: daysAgo(0, 2), type: 'in_transit', by: 'Bola Adebayo (Rider)', note: 'Out for delivery' },
        ],
        created_at: daysAgo(1), updated_at: daysAgo(0),
      },
      {
        id: 'dlv_3', tenant_id: 'cmp_swift', tracking_reference: ref('LFX', 2, '0064'),
        sender_name: 'Kunle Adeyemi', sender_phone: '+234 810 222 1111',
        receiver_name: 'Ibrahim Musa', receiver_phone: '+234 806 444 3333',
        pickup_address: '7 Ocean Road, Lekki Phase 1, Lagos', delivery_address: '3 Gana Street, Abuja',
        package_description: 'Documents (courier)', package_value: 0, delivery_fee: 4500,
        amount_to_collect: 4500, payment_status: 'unpaid', payment_method: 'cash_on_delivery',
        assigned_rider_id: 'rid_1', status: 'assigned',
        otp: null,
        scheduled_date: isoDate(daysAhead(1)),
        events: [
          { at: daysAgo(2, 1), type: 'created', by: 'Grace Mensah (Dispatcher)' },
          { at: daysAgo(2, 3), type: 'assigned', by: 'Grace Mensah (Dispatcher)', note: 'Assigned to Chinedu Eze' },
        ],
        created_at: daysAgo(2), updated_at: daysAgo(2),
      },
      {
        id: 'dlv_4', tenant_id: 'cmp_swift', tracking_reference: ref('LFX', 2, '0065'),
        sender_name: 'Ibrahim Musa', sender_phone: '+234 806 444 3333',
        receiver_name: 'Fatima Bello', receiver_phone: '+234 807 555 4444',
        pickup_address: '3 Gana Street, Abuja', delivery_address: '88 Adeniran Ogunsanya, Mushin, Lagos',
        package_description: 'Pharmaceutical samples', package_value: 120000, delivery_fee: 6000,
        amount_to_collect: 0, payment_status: 'paid', payment_method: 'prepaid',
        assigned_rider_id: null, status: 'pending',
        otp: null,
        scheduled_date: isoDate(daysAhead(2)),
        events: [
          { at: daysAgo(2, 5), type: 'created', by: 'Grace Mensah (Dispatcher)' },
        ],
        created_at: daysAgo(2), updated_at: daysAgo(2),
      },
      {
        id: 'dlv_5', tenant_id: 'cmp_swift', tracking_reference: ref('LFX', 3, '0061'),
        sender_name: 'LogiFlow Warehouse', sender_phone: '+234 803 555 1111',
        receiver_name: 'Tunde Bakare', receiver_phone: '+234 808 666 5555',
        pickup_address: '14 Admiralty Way, Lekki, Lagos', delivery_address: '22 Adeola Odeku, VI, Lagos',
        package_description: 'Laptop (high value)', package_value: 480000, delivery_fee: 7500,
        amount_to_collect: 0, payment_status: 'paid', payment_method: 'card',
        assigned_rider_id: 'rid_2', status: 'pending',
        otp: null,
        scheduled_date: isoDate(daysAhead(1)),
        events: [
          { at: daysAgo(3, 2), type: 'created', by: 'Tunde Adebayo (Owner)' },
        ],
        created_at: daysAgo(3), updated_at: daysAgo(3),
      },
      {
        id: 'dlv_6', tenant_id: 'cmp_swift', tracking_reference: ref('LFX', 0, '0071'),
        sender_name: 'Tunde Bakare', sender_phone: '+234 808 666 5555',
        receiver_name: 'Fatima Bello', receiver_phone: '+234 807 555 4444',
        pickup_address: '22 Adeola Odeku, VI, Lagos', delivery_address: '88 Adeniran Ogunsanya, Mushin, Lagos',
        package_description: 'Cake (fragile)', package_value: 25000, delivery_fee: 3000,
        amount_to_collect: 28000, payment_status: 'unpaid', payment_method: 'cash_on_delivery',
        assigned_rider_id: null, status: 'pending',
        otp: null,
        scheduled_date: isoDate(daysAgo(0)),
        events: [
          { at: daysAgo(0, -2), type: 'created', by: 'Grace Mensah (Dispatcher)' },
        ],
        created_at: daysAgo(0), updated_at: daysAgo(0),
      },

      /* delivered — for tracking page & reports */
      {
        id: 'dlv_7', tenant_id: 'cmp_swift', tracking_reference: ref('LFX', 6, '0058'),
        sender_name: 'LogiFlow Warehouse', sender_phone: '+234 803 555 1111',
        receiver_name: 'Ngozi Okeke', receiver_phone: '+234 805 333 2222',
        pickup_address: '14 Admiralty Way, Lekki, Lagos', delivery_address: '15 Allen Avenue, Ikeja, Lagos',
        package_description: 'Fridge (white goods)', package_value: 185000, delivery_fee: 9000,
        amount_to_collect: 0, payment_status: 'paid', payment_method: 'bank_transfer',
        assigned_rider_id: 'rid_1', status: 'delivered',
        otp: { code: null, status: 'verified', verified_at: daysAgo(6) },
        delivered_at: daysAgo(6),
        events: [
          { at: daysAgo(7, 1), type: 'created', by: 'Grace Mensah (Dispatcher)' },
          { at: daysAgo(7, 2), type: 'assigned', by: 'Grace Mensah (Dispatcher)', note: 'Assigned to Chinedu Eze' },
          { at: daysAgo(6, 3), type: 'in_transit', by: 'Chinedu Eze (Rider)' },
          { at: daysAgo(6, 5), type: 'otp_verified', by: 'Chinedu Eze (Rider)', note: 'OTP confirmed by receiver' },
          { at: daysAgo(6, 5), type: 'delivered', by: 'Chinedu Eze (Rider)', note: 'Delivered to receiver' },
        ],
        created_at: daysAgo(7), updated_at: daysAgo(6),
      },
      {
        id: 'dlv_8', tenant_id: 'cmp_swift', tracking_reference: ref('LFX', 8, '0055'),
        sender_name: 'Ibrahim Musa', sender_phone: '+234 806 444 3333',
        receiver_name: 'Kunle Adeyemi', receiver_phone: '+234 810 222 1111',
        pickup_address: '3 Gana Street, Abuja', delivery_address: '7 Ocean Road, Lekki Phase 1, Lagos',
        package_description: 'Jewellery case', package_value: 950000, delivery_fee: 12000,
        amount_to_collect: 12000, payment_status: 'paid', payment_method: 'cash_on_delivery',
        assigned_rider_id: 'rid_2', status: 'delivered',
        otp: { code: null, status: 'verified', verified_at: daysAgo(8) },
        delivered_at: daysAgo(8),
        events: [
          { at: daysAgo(9, 1), type: 'created', by: 'Tunde Adebayo (Owner)' },
          { at: daysAgo(9, 2), type: 'assigned', by: 'Grace Mensah (Dispatcher)', note: 'Assigned to Bola Adebayo' },
          { at: daysAgo(8, 1), type: 'in_transit', by: 'Bola Adebayo (Rider)' },
          { at: daysAgo(8, 4), type: 'otp_verified', by: 'Bola Adebayo (Rider)', note: 'OTP confirmed by receiver' },
          { at: daysAgo(8, 4), type: 'delivered', by: 'Bola Adebayo (Rider)', note: 'Collected ₦12,000 COD' },
        ],
        created_at: daysAgo(9), updated_at: daysAgo(8),
      },
      {
        id: 'dlv_9', tenant_id: 'cmp_swift', tracking_reference: ref('LFX', 10, '0051'),
        sender_name: 'LogiFlow Warehouse', sender_phone: '+234 803 555 1111',
        receiver_name: 'Ibrahim Musa', receiver_phone: '+234 806 444 3333',
        pickup_address: '14 Admiralty Way, Lekki, Lagos', delivery_address: '3 Gana Street, Abuja',
        package_description: 'Office supplies crate', package_value: 45000, delivery_fee: 4500,
        amount_to_collect: 4500, payment_status: 'paid', payment_method: 'cash_on_delivery',
        assigned_rider_id: 'rid_1', status: 'delivered',
        otp: { code: null, status: 'verified', verified_at: daysAgo(10) },
        delivered_at: daysAgo(10),
        events: [
          { at: daysAgo(11, 1), type: 'created', by: 'Grace Mensah (Dispatcher)' },
          { at: daysAgo(11, 2), type: 'assigned', by: 'Grace Mensah (Dispatcher)', note: 'Assigned to Chinedu Eze' },
          { at: daysAgo(10, 1), type: 'in_transit', by: 'Chinedu Eze (Rider)' },
          { at: daysAgo(10, 3), type: 'delivered', by: 'Chinedu Eze (Rider)' },
        ],
        created_at: daysAgo(11), updated_at: daysAgo(10),
      },
      {
        id: 'dlv_10', tenant_id: 'cmp_swift', tracking_reference: ref('LFX', 14, '0047'),
        sender_name: 'Tunde Bakare', sender_phone: '+234 808 666 5555',
        receiver_name: 'Ngozi Okeke', receiver_phone: '+234 805 333 2222',
        pickup_address: '22 Adeola Odeku, VI, Lagos', delivery_address: '15 Allen Avenue, Ikeja, Lagos',
        package_description: 'Books (x12)', package_value: 18000, delivery_fee: 2000,
        amount_to_collect: 0, payment_status: 'paid', payment_method: 'prepaid',
        assigned_rider_id: 'rid_2', status: 'delivered',
        otp: { code: null, status: 'verified', verified_at: daysAgo(14) },
        delivered_at: daysAgo(14),
        events: [
          { at: daysAgo(15, 1), type: 'created', by: 'Grace Mensah (Dispatcher)' },
          { at: daysAgo(15, 2), type: 'assigned', by: 'Grace Mensah (Dispatcher)', note: 'Assigned to Bola Adebayo' },
          { at: daysAgo(14, 2), type: 'in_transit', by: 'Bola Adebayo (Rider)' },
          { at: daysAgo(14, 4), type: 'delivered', by: 'Bola Adebayo (Rider)' },
        ],
        created_at: daysAgo(15), updated_at: daysAgo(14),
      },
      {
        id: 'dlv_11', tenant_id: 'cmp_swift', tracking_reference: ref('LFX', 18, '0042'),
        sender_name: 'LogiFlow Warehouse', sender_phone: '+234 803 555 1111',
        receiver_name: 'Fatima Bello', receiver_phone: '+234 807 555 4444',
        pickup_address: '14 Admiralty Way, Lekki, Lagos', delivery_address: '88 Adeniran Ogunsanya, Mushin, Lagos',
        package_description: 'Home appliances set', package_value: 240000, delivery_fee: 8000,
        amount_to_collect: 8000, payment_status: 'paid', payment_method: 'bank_transfer',
        assigned_rider_id: 'rid_1', status: 'delivered',
        otp: { code: null, status: 'verified', verified_at: daysAgo(18) },
        delivered_at: daysAgo(18),
        events: [
          { at: daysAgo(19, 1), type: 'created', by: 'Tunde Adebayo (Owner)' },
          { at: daysAgo(19, 3), type: 'assigned', by: 'Grace Mensah (Dispatcher)', note: 'Assigned to Chinedu Eze' },
          { at: daysAgo(18, 2), type: 'in_transit', by: 'Chinedu Eze (Rider)' },
          { at: daysAgo(18, 5), type: 'delivered', by: 'Chinedu Eze (Rider)' },
        ],
        created_at: daysAgo(19), updated_at: daysAgo(18),
      },
      {
        id: 'dlv_12', tenant_id: 'cmp_swift', tracking_reference: ref('LFX', 4, '0059'),
        sender_name: 'Tunde Bakare', sender_phone: '+234 808 666 5555',
        receiver_name: 'Kunle Adeyemi', receiver_phone: '+234 810 222 1111',
        pickup_address: '22 Adeola Odeku, VI, Lagos', delivery_address: '7 Ocean Road, Lekki Phase 1, Lagos',
        package_description: 'Gaming console', package_value: 310000, delivery_fee: 5000,
        amount_to_collect: 0, payment_status: 'paid', payment_method: 'card',
        assigned_rider_id: 'rid_3', status: 'failed',
        otp: { code: null, status: 'exhausted' },
        failed_reason: 'Receiver unreachable after 3 attempts',
        delivered_at: null,
        events: [
          { at: daysAgo(5, 1), type: 'created', by: 'Grace Mensah (Dispatcher)' },
          { at: daysAgo(5, 2), type: 'assigned', by: 'Grace Mensah (Dispatcher)', note: 'Assigned to Musa Abdullahi' },
          { at: daysAgo(4, 1), type: 'in_transit', by: 'Musa Abdullahi (Rider)' },
          { at: daysAgo(4, 4), type: 'otp_failed', by: 'Musa Abdullahi (Rider)', note: 'OTP attempts exhausted' },
          { at: daysAgo(4, 5), type: 'failed', by: 'Musa Abdullahi (Rider)', note: 'Receiver unreachable after 3 attempts' },
        ],
        created_at: daysAgo(5), updated_at: daysAgo(4),
      },
    ];

    const notifications = [
      { id: 'ntf_1', tenant_id: 'cmp_swift', delivery_id: 'dlv_1', type: 'delivery_notice', channel: 'sms', sender_id: 'LOGIFLOW', recipient: '+234 810 222 1111', status: 'delivered', created_at: daysAgo(0), sent_at: daysAgo(0) },
      { id: 'ntf_2', tenant_id: 'cmp_swift', delivery_id: 'dlv_1', type: 'otp', channel: 'sms', sender_id: 'LOGIFLOW', recipient: '+234 810 222 1111', status: 'delivered', created_at: daysAgo(0), sent_at: daysAgo(0) },
      { id: 'ntf_3', tenant_id: 'cmp_swift', delivery_id: 'dlv_2', type: 'delivery_notice', channel: 'sms', sender_id: 'LOGIFLOW', recipient: '+234 805 333 2222', status: 'delivered', created_at: daysAgo(0), sent_at: daysAgo(0) },
      { id: 'ntf_4', tenant_id: 'cmp_swift', delivery_id: 'dlv_2', type: 'otp', channel: 'sms', sender_id: 'LOGIFLOW', recipient: '+234 805 333 2222', status: 'delivered', created_at: daysAgo(0), sent_at: daysAgo(0) },
      { id: 'ntf_5', tenant_id: 'cmp_swift', delivery_id: 'dlv_7', type: 'delivery_confirmation', channel: 'sms', sender_id: 'LOGIFLOW', recipient: '+234 805 333 2222', status: 'delivered', created_at: daysAgo(6), sent_at: daysAgo(6) },
      { id: 'ntf_6', tenant_id: 'cmp_swift', delivery_id: 'dlv_12', type: 'delivery_confirmation', channel: 'sms', sender_id: 'LOGIFLOW', recipient: '+234 810 222 1111', status: 'failed', error_message: 'Number unreachable (carrier: 404)', created_at: daysAgo(4), sent_at: null },
      { id: 'ntf_7', tenant_id: 'cmp_swift', delivery_id: 'dlv_8', type: 'delivery_confirmation', channel: 'sms', sender_id: 'LOGIFLOW', recipient: '+234 810 222 1111', status: 'delivered', created_at: daysAgo(8), sent_at: daysAgo(8) },
    ];

    const audit_logs = [
      { id: 'aud_1', tenant_id: 'cmp_swift', actor: 'Tunde Adebayo', actor_role: 'company_owner', action: 'delivery.create', resource: 'delivery LFX-' + isoDate(daysAgo(1)).replace(/-/g, '') + '-0066', at: daysAgo(1) },
      { id: 'aud_2', tenant_id: 'cmp_swift', actor: 'Grace Mensah', actor_role: 'dispatcher', action: 'delivery.assign', resource: 'delivery LFX-' + isoDate(daysAgo(1)).replace(/-/g, '') + '-0066', at: daysAgo(1) },
      { id: 'aud_3', tenant_id: null, actor: 'Amara Okafor', actor_role: 'platform_admin', action: 'company.approve', resource: 'company cmp_naija', at: daysAgo(35) },
      { id: 'aud_4', tenant_id: 'cmp_swift', actor: 'Grace Mensah', actor_role: 'dispatcher', action: 'otp.generate', resource: 'delivery LFX-' + isoDate(daysAgo(0)).replace(/-/g, '') + '-0067', at: daysAgo(0) },
      { id: 'aud_5', tenant_id: null, actor: 'Amara Okafor', actor_role: 'platform_admin', action: 'request.approve', resource: 'request req_hrs', at: daysAgo(5) },
      { id: 'aud_6', tenant_id: 'cmp_swift', actor: 'Tunde Adebayo', actor_role: 'company_owner', action: 'settings.update', resource: 'reconciliation.toggle', at: daysAgo(2) },
      { id: 'aud_7', tenant_id: null, actor: 'Amara Okafor', actor_role: 'platform_admin', action: 'user.suspend', resource: 'rider Ifeoma Nwosu', at: daysAgo(12) },
      { id: 'aud_8', tenant_id: 'cmp_swift', actor: 'Chinedu Eze', actor_role: 'rider', action: 'payment.collect', resource: 'delivery LFX-' + isoDate(daysAgo(8)).replace(/-/g, '') + '-0055', at: daysAgo(8) },
    ];

    const company_requests = [
      { id: 'req_1', company_name: 'Horizon Express', legal_name: 'Horizon Express Nigeria Plc', full_name: 'Daniel Adewale', email: 'hello@horizonexpress.ng', phone: '+234 809 555 7788', plan_id: 'plan_pro', payment_status: 'paid', payment_reference: 'TXN-88214', payment_amount: 60000, status: 'provisioned', provisioned_company_id: 'cmp_horizon', reviewed_by: 'Amara Okafor', reviewed_at: daysAgo(5), created_at: daysAgo(140) },
      { id: 'req_2', company_name: 'Lagos QuickShip', legal_name: null, full_name: 'Babatunde Oyedeji', email: 'ops@lagosquickship.ng', phone: '+234 805 123 9988', plan_id: 'plan_starter', payment_status: 'paid', payment_reference: 'TXN-90112', payment_amount: 15000, status: 'pending', reviewed_by: null, reviewed_at: null, created_at: daysAgo(0) },
      { id: 'req_3', company_name: 'Kano Haulage & Delivery', legal_name: 'KHAD Logistics Ltd', full_name: 'Yusuf Bala', email: 'yusuf@khad.ng', phone: '+234 802 777 5566', plan_id: 'plan_growth', payment_status: 'unpaid', payment_amount: 35000, status: 'pending', reviewed_by: null, reviewed_at: null, created_at: daysAgo(1) },
      { id: 'req_4', company_name: 'Abuja QuickMoves', legal_name: null, full_name: 'Halima Sani', email: 'info@quickmoves.ng', phone: '+234 803 222 1100', plan_id: 'plan_starter', payment_status: 'paid', payment_reference: 'TXN-77431', payment_amount: 15000, status: 'rejected', notes: 'Duplicate of an existing company request (see req_2025)', reviewed_by: 'Amara Okafor', reviewed_at: daysAgo(3), created_at: daysAgo(8) },
    ];

    const plans = [
      {
        id: 'plan_starter', name: 'Starter', price: 15000, currency: 'NGN', period: '/month',
        limits: { deliveries: 200, riders: 5, staff: 3 },
        features: ['Up to 200 deliveries/month', '5 riders', '3 staff accounts', 'SMS notifications (branded sender ID)', 'Public tracking page', 'Email support'],
        popular: false, active: true, companies: 3,
      },
      {
        id: 'plan_growth', name: 'Growth', price: 35000, currency: 'NGN', period: '/month',
        limits: { deliveries: 1000, riders: 25, staff: 10 },
        features: ['Up to 1,000 deliveries/month', '25 riders', '10 staff accounts', 'SMS notifications (branded sender ID)', 'Public tracking page', 'Reconciliation & reporting', 'Priority support'],
        popular: true, active: true, companies: 2,
      },
      {
        id: 'plan_pro', name: 'Pro', price: 60000, currency: 'NGN', period: '/month',
        limits: { deliveries: null, riders: null, staff: 50 },
        features: ['Unlimited deliveries', 'Unlimited riders', '50 staff accounts', 'SMS notifications (branded sender ID)', 'Public tracking page', 'Advanced analytics & exports', 'Rider app access', 'Dedicated account manager'],
        popular: false, active: true, companies: 1,
      },
    ];

    const subscriptions = [
      { id: 'sub_swift', tenant_id: 'cmp_swift', plan_id: 'plan_growth', status: 'active', start_date: daysAgo(210), renewal_date: daysAhead(8), auto_renew: true },
      { id: 'sub_horizon', tenant_id: 'cmp_horizon', plan_id: 'plan_pro', status: 'active', start_date: daysAgo(140), renewal_date: daysAhead(34), auto_renew: true },
      { id: 'sub_naija', tenant_id: 'cmp_naija', plan_id: 'plan_starter', status: 'active', start_date: daysAgo(35), renewal_date: daysAhead(25), auto_renew: false },
    ];

    return {
      companies, users, customers, riders, deliveries,
      notifications, audit_logs, company_requests, plans, subscriptions,
      meta: { seeded_at: now },
    };
  }

  /* ---------------- load / persist ---------------- */

  function loadDB() {
    try {
      const raw = localStorage.getItem(DB_KEY);
      const parsed = raw ? JSON.parse(raw) : null;

      // If we have the new key but it's missing deliveries, migrate from old key
      if (parsed && !Array.isArray(parsed.deliveries)) {
        const oldRaw = localStorage.getItem('lms_db_v1');
        if (oldRaw) {
          persist(JSON.parse(oldRaw));
          return JSON.parse(oldRaw);
        }
        // fall through to seed
      }

      // If new key has valid data, use it
      if (parsed && Array.isArray(parsed.deliveries)) return parsed;

      // Migration: if old key exists and new key is empty/missing, copy across
      const oldRaw = localStorage.getItem('lms_db_v1');
      if (oldRaw && !parsed) {
        persist(JSON.parse(oldRaw));
        return JSON.parse(oldRaw);
      }
    } catch (e) {
      /* fall through to seed — any corruption triggers re-seed */
    }
    const seed = buildSeed();
    persist(seed);
    return seed;
  }

  function persist(db) {
    try {
      localStorage.setItem(DB_KEY, JSON.stringify(db));
    } catch (e) {
      /* storage full — data stays in memory */
    }
  }

  /* ---------------- auth (demo) ---------------- */

  const DEMO_ACCOUNTS = {
    admin: { email: 'admin@logiflow.ng', password: 'Demo1234!', user_id: 'usr_admin' },
    owner: { email: 'owner@logiflow.ng', password: 'Demo1234!', user_id: 'usr_owner' },
    dispatcher: { email: 'dispatch@logiflow.ng', password: 'Demo1234!', user_id: 'usr_dispatch' },
    rider1: { email: 'rider1@logiflow.ng', password: 'Demo1234!', user_id: 'usr_rider1' },
    rider2: { email: 'rider2@logiflow.ng', password: 'Demo1234!', user_id: 'usr_rider2' },
  };

  function login(email, password) {
    const db = loadDB();
    const user = db.users.find((u) => u.email.toLowerCase() === email.toLowerCase());
    if (!user) return { ok: false, error: 'No account found with that email.' };
    const acct = Object.values(DEMO_ACCOUNTS).find((a) => a.email === user.email);
    if (!acct || password !== acct.password) {
      return { ok: false, error: 'Incorrect password. Demo accounts use "Demo1234!".' };
    }
    if (user.status === 'suspended') return { ok: false, error: 'This account has been suspended.' };
    const session = { user_id: user.id, email: user.email, role: user.role, full_name: user.full_name, tenant_id: user.tenant_id, signed_in_at: new Date().toISOString() };
    localStorage.setItem(AUTH_KEY, JSON.stringify(session));
    return { ok: true, user: db.users.find((u) => u.id === user.id) };
  }

  function logout() {
    localStorage.removeItem(AUTH_KEY);
  }

  function currentUser() {
    try {
      const raw = localStorage.getItem(AUTH_KEY);
      if (!raw) return null;
      const session = JSON.parse(raw);
      const db = loadDB();
      const user = db.users.find((u) => u.id === session.user_id);
      if (!user) return null;
      return user;
    } catch (e) {
      return null;
    }
  }

  /* ---------------- API ---------------- */

  const db = loadDB();

  const api = {
    db,

    reset() {
      localStorage.removeItem(DB_KEY);
      localStorage.removeItem(AUTH_KEY);
      const seeded = buildSeed();
      persist(seeded);
      for (const k in seeded) db[k] = seeded[k];
    },

    save() {
      persist(db);
    },

    /* --- auth --- */
    login,
    logout,
    currentUser,

    /* --- deliveries --- */
    nextRef(prefix, company) {
      const d = new Date();
      const dateStr = isoDate(d).replace(/-/g, '');
      const p = prefix || company.sender_id || 'LMS';
      return `${p}-${dateStr}-${String(Math.floor(100 + Math.random() * 900))}`;
    },

    createDelivery(fields) {
      const d = new Date().toISOString();
      const delivery = {
        id: uid('dlv'),
        tenant_id: fields.tenant_id,
        tracking_reference: this.nextRef(fields.prefix),
        sender_name: fields.sender_name,
        sender_phone: fields.sender_phone || '',
        receiver_name: fields.receiver_name,
        receiver_phone: fields.receiver_phone,
        pickup_address: fields.pickup_address,
        delivery_address: fields.delivery_address,
        package_description: fields.package_description || null,
        package_value: Number(fields.package_value) || 0,
        delivery_fee: Number(fields.delivery_fee) || 0,
        amount_to_collect: Number(fields.amount_to_collect) || 0,
        payment_status: fields.payment_status || 'unpaid',
        payment_method: fields.payment_method || 'cash_on_delivery',
        assigned_rider_id: null,
        status: 'pending',
        otp: null,
        scheduled_date: fields.scheduled_date || isoDate(new Date()),
        events: [{ at: d, type: 'created', by: (currentUser() || { full_name: 'Unknown', role: 'dispatcher' }).full_name + ' (' + roleLabel(currentUser()?.role) + ')' }],
        created_at: d,
        updated_at: d,
      };
      db.deliveries.unshift(delivery);
      this.logAudit('delivery.create', 'delivery ' + delivery.tracking_reference, delivery.tenant_id);
      this.save();
      return delivery;
    },

    assignDelivery(id, riderId, actor) {
      const dlv = db.deliveries.find((x) => x.id === id);
      if (!dlv) return;
      dlv.assigned_rider_id = riderId;
      dlv.status = 'assigned';
      dlv.updated_at = new Date().toISOString();
      dlv.events.push({ at: dlv.updated_at, type: 'assigned', by: actor, note: 'Assigned to rider' });
      this.logAudit('delivery.assign', 'delivery ' + dlv.tracking_reference, dlv.tenant_id, actor);
      this.save();
    },

    startTransit(id, actor) {
      const dlv = db.deliveries.find((x) => x.id === id);
      if (!dlv) return;
      dlv.status = 'in_transit';
      dlv.updated_at = new Date().toISOString();
      dlv.events.push({ at: dlv.updated_at, type: 'in_transit', by: actor, note: 'Out for delivery' });
      this.save();
    },

    generateOtp(id, actor) {
      const dlv = db.deliveries.find((x) => x.id === id);
      if (!dlv) return;
      dlv.otp = {
        code: String(Math.floor(1000 + Math.random() * 9000)),
        expires_at: new Date(Date.now() + 15 * 60000).toISOString(),
        attempts: 0,
        max_attempts: 5,
        status: 'active',
        sent_by: actor,
      };
      dlv.updated_at = new Date().toISOString();
      dlv.events.push({ at: dlv.updated_at, type: 'otp_requested', by: actor, note: 'OTP sent to receiver via SMS' });
      db.notifications.unshift({
        id: uid('ntf'), tenant_id: dlv.tenant_id, delivery_id: dlv.id, type: 'otp', channel: 'sms',
        sender_id: this.senderIdFor(dlv.tenant_id), recipient: dlv.receiver_phone, status: 'delivered',
        created_at: dlv.updated_at, sent_at: dlv.updated_at,
      });
      this.logAudit('otp.generate', 'delivery ' + dlv.tracking_reference, dlv.tenant_id, actor);
      this.save();
      return dlv.otp;
    },

    verifyOtp(id, code, actor) {
      const dlv = db.deliveries.find((x) => x.id === id);
      if (!dlv || !dlv.otp || dlv.otp.status !== 'active') return { ok: false, error: 'No active OTP for this delivery.' };
      if (dlv.otp.attempts >= dlv.otp.max_attempts) return { ok: false, error: 'OTP attempts exhausted. Generate a new OTP.' };
      dlv.otp.attempts += 1;
      if (code === dlv.otp.code) {
        dlv.otp.status = 'verified';
        dlv.otp.verified_at = new Date().toISOString();
        dlv.status = 'delivered';
        dlv.delivered_at = new Date().toISOString();
        dlv.updated_at = dlv.delivered_at;
        dlv.events.push(
          { at: dlv.delivered_at, type: 'otp_verified', by: actor, note: 'OTP confirmed by receiver' },
          { at: dlv.delivered_at, type: 'delivered', by: actor, note: 'Delivered to receiver' }
        );
        if (dlv.amount_to_collect > 0 && dlv.payment_status === 'unpaid') {
          dlv.payment_status = 'paid';
          dlv.events.push({ at: dlv.delivered_at, type: 'payment_collected', by: actor, note: 'Collected ' + naira(dlv.amount_to_collect) + ' (COD)' });
        }
        db.notifications.unshift({
          id: uid('ntf'), tenant_id: dlv.tenant_id, delivery_id: dlv.id, type: 'delivery_confirmation', channel: 'sms',
          sender_id: this.senderIdFor(dlv.tenant_id), recipient: dlv.receiver_phone, status: 'delivered',
          created_at: dlv.delivered_at, sent_at: dlv.delivered_at,
        });
        this.logAudit('otp.verify', 'delivery ' + dlv.tracking_reference, dlv.tenant_id, actor);
        this.save();
        return { ok: true, delivery: dlv };
      }
      if (dlv.otp.attempts >= dlv.otp.max_attempts) dlv.otp.status = 'exhausted';
      this.save();
      return { ok: false, error: 'Incorrect OTP code. ' + (dlv.otp.max_attempts - dlv.otp.attempts) + ' attempts remaining.' };
    },

    failDelivery(id, reason, actor) {
      const dlv = db.deliveries.find((x) => x.id === id);
      if (!dlv) return;
      dlv.status = 'failed';
      dlv.failed_reason = reason;
      dlv.updated_at = new Date().toISOString();
      dlv.events.push({ at: dlv.updated_at, type: 'failed', by: actor, note: reason });
      this.logAudit('delivery.fail', 'delivery ' + dlv.tracking_reference, dlv.tenant_id, actor);
      this.save();
    },

    cancelDelivery(id, actor) {
      const dlv = db.deliveries.find((x) => x.id === id);
      if (!dlv) return;
      dlv.status = 'cancelled';
      dlv.updated_at = new Date().toISOString();
      dlv.events.push({ at: dlv.updated_at, type: 'cancelled', by: actor, note: 'Delivery cancelled' });
      this.save();
    },

    /* --- customers --- */
    addCustomer(fields) {
      const c = Object.assign({ id: uid('cus'), tenant_id: 'cmp_swift', created_at: new Date().toISOString() }, fields);
      db.customers.unshift(c);
      this.logAudit('customer.create', 'customer ' + c.name, c.tenant_id);
      this.save();
      return c;
    },
    updateCustomer(id, fields) {
      const c = db.customers.find((x) => x.id === id);
      if (c) { Object.assign(c, fields); this.save(); }
      return c;
    },
    deleteCustomer(id) {
      db.customers = db.customers.filter((x) => x.id !== id);
      this.logAudit('customer.delete', 'customer ' + id, 'cmp_swift');
      this.save();
    },

    /* --- riders --- */
    addRider(fields) {
      const r = Object.assign({ id: uid('rid'), tenant_id: 'cmp_swift', user_id: null, assigned_count: 0, completed_total: 0, otp_rate: 0, status: 'active', created_at: new Date().toISOString() }, fields);
      db.riders.unshift(r);
      this.logAudit('rider.create', 'rider ' + r.full_name, r.tenant_id);
      this.save();
      return r;
    },
    updateRider(id, fields) {
      const r = db.riders.find((x) => x.id === id);
      if (r) { Object.assign(r, fields); this.save(); }
      return r;
    },
    deleteRider(id) {
      db.riders = db.riders.filter((x) => x.id !== id);
      this.save();
    },

    /* --- reconciliation --- */
    reconcileDelivery(dlvId) {
      const dlv = db.deliveries.find((x) => x.id === dlvId);
      if (!dlv) return;
      const company = db.companies.find((c) => c.id === dlv.tenant_id);
      if (!company.reconciliation) company.reconciliation = { enabled: true, statuses: { pending: 0, remitted: 0, reconciled: 0, not_required: 0 }, expected_naira: 0, collected_naira: 0, history: [], reminders_sent: 0 };
      company.reconciliation.statuses.remitted = (company.reconciliation.statuses.remitted || 0) - 1;
      company.reconciliation.statuses.reconciled = (company.reconciliation.statuses.reconciled || 0) + 1;
      company.reconciliation.collected_naira += dlv.amount_to_collect || 0;
      company.reconciliation.history.unshift({ delivery_ref: dlv.tracking_reference, rider: riderName(dlv.assigned_rider_id), amount: dlv.amount_to_collect || 0, status: 'reconciled', at: new Date().toISOString() });
      this.logAudit('reconciliation.reconcile', 'delivery ' + dlv.tracking_reference, dlv.tenant_id);
      this.save();
    },
    sendReminder(dlvId) {
      const dlv = db.deliveries.find((x) => x.id === dlvId);
      const company = db.companies.find((c) => c.id === dlv.tenant_id);
      if (dlv && company && company.reconciliation) {
        company.reconciliation.reminders_sent = (company.reconciliation.reminders_sent || 0) + 1;
        company.reconciliation.statuses.pending = (company.reconciliation.statuses.pending || 0) - 1;
        company.reconciliation.statuses.remitted = (company.reconciliation.statuses.remitted || 0) + 1;
        this.logAudit('reconciliation.reminder', 'delivery ' + dlv.tracking_reference, dlv.tenant_id);
        this.save();
      }
    },

    /* --- admin --- */
    companyRequestStatus(id, status, note) {
      const req = db.company_requests.find((r) => r.id === id);
      if (!req) return;
      req.status = status;
      req.notes = note || req.notes;
      req.reviewed_by = currentUser()?.full_name || 'Amara Okafor';
      req.reviewed_at = new Date().toISOString();
      if (status === 'provisioned' || status === 'approved') {
        req.payment_status = 'paid';
        if (!req.payment_reference) req.payment_reference = 'TXN-' + Math.floor(10000 + Math.random() * 89999);
      }
      this.logAudit('request.' + status, 'request ' + req.id);
      this.save();
    },

    togglePlanActive(planId) {
      const p = db.plans.find((x) => x.id === planId);
      if (p) { p.active = !p.active; this.save(); }
    },

    updatePlan(planId, fields) {
      const p = db.plans.find((x) => x.id === planId);
      if (p) { Object.assign(p, fields); this.logAudit('plan.update', 'plan ' + p.name); this.save(); }
    },

    /* --- audit --- */
    senderIdFor(tenantId) {
      const c = db.companies.find((x) => x.id === tenantId);
      return (c && c.sender_id) ? c.sender_id : 'LOGIFLOW';
    },

    logAudit(action, resource, tenantId, actor) {
      const u = currentUser();
      db.audit_logs.unshift({
        id: uid('aud'),
        tenant_id: tenantId || null,
        actor: actor || (u ? u.full_name : 'System'),
        actor_role: actor ? 'rider' : (u ? u.role : 'system'),
        action, resource,
        at: new Date().toISOString(),
      });
    },
  };

  function roleLabel(role) {
    return { platform_admin: 'Platform Admin', company_owner: 'Owner', dispatcher: 'Dispatcher', rider: 'Rider' }[role] || 'User';
  }

  function riderName(id) {
    const r = db.riders.find((x) => x.id === id);
    return r ? r.full_name : 'Unassigned';
  }

  global.LMS = { api, uid, naira, daysAgo };

  /* expose shared helpers to other scripts */
  global.LMSHelpers = {
    roleLabel,
    riderName,
  };
})(window);
