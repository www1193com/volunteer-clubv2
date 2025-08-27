# volunteer-clubv2 — ระบบสมัครสมาชิกชมรม **มรย จิตอาสา**

PHP + MySQL (XAMPP) + TailwindCSS

**ลิงก์**

* ผู้ใช้ (User): `http://localhost/volunteer-clubv2/public/index.php`
* แอดมิน (Admin): `http://localhost/volunteer-clubv2/admin/admin_login.php`
* GitHub: `https://github.com/www1193com/volunteer-clubv2`

**บัญชีแอดมินตั้งต้น**

* E-mail: `volunteerclub@yru.ac.th`
* Password: `Yru@12345`  *(แนะนำให้เปลี่ยนทันทีหลังติดตั้ง)*

---

## คุณสมบัติหลัก

* 👩‍🎓 สมัครสมาชิก/เข้าสู่ระบบ และแก้ไข **โปรไฟล์นักศึกษา**
* 🗞️ **กระดานข่าว (Posts)**: เพิ่ม/แก้ไข/ลบ + อัปโหลดรูป (jpg/png/webp/gif ≤ 3MB)
* 🗓️ **ปฏิทินกลาง (Calendar)**: เพิ่ม/แก้ไข/ลบกิจกรรม (ชื่อ/วันเวลา/สถานที่/รายละเอียด)
* 🖼️ หน้า **Events** (ฝั่งผู้ใช้): แสดงข่าวล่าสุด + ปุ่ม/Modal “ดูทั้งหมด” และปฏิทินกิจกรรม
* 🔒 แยกสิทธิ์ผู้ใช้/ผู้ดูแลด้วย Session, Navbar เปลี่ยนปุ่มอัตโนมัติ (Login/Logout/สวัสดี {ชื่อ}/Admin)

---

## วิธีติดตั้งใช้งาน (XAMPP – Windows)

1. **คัดลอกโค้ดลง htdocs**
   วางโฟลเดอร์โปรเจ็กต์ไว้ที่ `D:\xampp\htdocs\volunteer-clubv2`

2. **สร้างฐานข้อมูลและตาราง** *(เฉพาะโครงสร้าง – ไม่มีข้อมูลตัวอย่าง)*
   เปิด **phpMyAdmin → SQL** แล้ววางสคริปต์จากไฟล์ `database/schema.sql` ของโปรเจ็กต์
   *(หรือคัดลอกบล็อก SQL จากไฟล์นั้นมารันได้เลย)*

3. **เปิดไฟล์ `config/db.php` และแก้ค่าการเชื่อมต่อฐานข้อมูล**
   ตั้งค่า `host / dbname / username / password` ให้ถูกต้อง

   > ถ้าจำเป็น ให้แก้ helper URL (`u()`/`purl()`) ให้ตรงกับ path ที่คุณวางโปรเจ็กต์

4. **เตรียมโฟลเดอร์อัปโหลด**
   สร้าง `public/uploads/` (ให้สิทธิ์เขียนไฟล์ได้)

5. **เปิดเบราว์เซอร์**

   * ผู้ใช้: `http://localhost/volunteer-clubv2/public/index.php` *(สมัครสมาชิก/เข้าสู่ระบบ/ดู Events)*
   * แอดมิน: `http://localhost/volunteer-clubv2/admin/admin_login.php` → **เข้าสู่ระบบ** → จัดการ **ข่าว/ปฏิทิน**

> หากยังไม่มีแอดมิน ให้สร้างแฮชรหัสผ่านแล้ว INSERT ลงตาราง `admins` ด้วยตนเอง
> (ดูตัวอย่างใน README ฉบับเต็มก่อนหน้า หรือสร้างผ่าน `password_hash()`)

---

## โครงสร้างโปรเจ็กต์ (โดยสรุป)

```
volunteer-clubv2/
├─ public/
│  ├─ index.php              # หน้าแรก (Dashboard)
│  ├─ register.php           # สมัครสมาชิก
│  ├─ process_register.php   # รับ POST สมัครสมาชิก
│  ├─ login.php              # ลงชื่อเข้าใช้
│  ├─ process_login.php      # รับ POST เข้าสู่ระบบ
│  ├─ logout.php             # ออกจากระบบ
│  ├─ profile.php            # โปรไฟล์นักศึกษา
│  ├─ events.php             # กิจกรรม + กระดานข่าว (มี modal ข่าวทั้งหมด)
│  └─ uploads/               # เก็บไฟล์รูปที่อัปโหลด
│
├─ admin/
│  ├─ _auth.php              # ตรวจสิทธิ์แอดมิน
│  ├─ admin_login.php        # ล็อกอินแอดมิน
│  ├─ admin_logout.php       # ออกจากระบบแอดมิน
│  ├─ posts.php              # CRUD ข่าว + อัปโหลดรูป
│  └─ calendar.php           # CRUD ปฏิทินกิจกรรม
│
├─ config/
│  └─ db.php                 # เชื่อม PDO + start session + URL helpers
│
├─ includes/
│  ├─ page_start.php         # <head> + ธีม/ฟอนต์ + navbar + เปิด <main>
│  ├─ page_end.php           # ปิด </main> + สคริปต์ท้ายหน้า
│  ├─ navbar.php             # render_navbar()
│  └─ footer.php             # render_footer()
│
├─ database/
│  └─ schema.sql             # โครงสร้างฐานข้อมูล
│
└─ README.md
```

---

