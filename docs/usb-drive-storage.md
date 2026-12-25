---
title: "8.3 USB drive storage"
section: Developer manual
order: 110
summary: Storage standards for power-independent backup devices.
---

This section outlines the best practices and standards for securely storing USB drives, hard drives, or other types of power-independent memory devices containing critical database backups. These guidelines are inspired by relevant ISO standards and military-grade storage protocols to ensure the integrity, availability, and confidentiality of data.

![Usb storage](img/usb-storage.svg)

This section aims to ensure proper handling and storage of backup devices to:

- Protect against data loss from server failures, natural disasters, or cyberattacks.  
- Mitigate risks of unauthorized access and physical damage.

Key Storage Guidelines

1. Device Characteristics

- Power Independent: The storage device must not require an external power source to retain data.  
- Offline: Ensure the device has no connection to any network, including the internet.  
- Tamper-Proof: Use write-protected USB drives or devices to prevent unauthorized data modification.  
- Physical Destruction Risk: The primary risk is physical destruction of the device. Measures to mitigate this are outlined below.

2. Storage Environment

Fire-Resistant Safe:

- Store devices in safes that meet ISO 1182 (non-combustibility of building materials) or similar fire-resistance standards.  
- Ensure the safe is rated to withstand temperatures exceeding 1000°C (1832°F) for at least one hour.

Temperature and Humidity Control:

- Maintain a stable environment with temperatures between 15°C and 25°C (59°F to 77°F).  
- Humidity levels should be between 40% and 60% to avoid condensation or static damage.

Access-Controlled Areas:

- Restrict access to authorized personnel using electronic locks or biometric systems compliant with ISO/IEC 24745 (biometric information protection).  
- Maintain a log of all access attempts.

3. Storage Media Handling

- Labeling: Clearly label devices with a unique identifier and date of the last backup.  
- Anti-Static Precautions: Store devices in anti-static bags to prevent electrical discharge.  
- Physical Damage Prevention: Use padded or shock-resistant containers.

4. Regular Maintenance and Testing

- Perform integrity checks on stored devices every 6 months.  
- Replace devices every 3 to 5 years to prevent data degradation.  
- Rotate backups to ensure redundancy.

5. Security Measures

- Encryption: Encrypt all data using AES-256 or higher, compliant with ISO/IEC 27040 (storage security).  
- Redundancy: Maintain multiple copies of the backup in geographically separate locations.  
- Physical Security: Use tamper-evident seals and inspect them regularly.

6. Disaster Recovery

Emergency Access Plan:

- Ensure at least two designated personnel have the ability to access the backup.  
- Keep an offsite copy in a similarly secure location.

Incident Response:

- In the event of device destruction, follow the predefined recovery protocol to deploy the project using the backup.

Summary of Device Properties

Power Independent  
Offline (no network connection)  
Resilient to software-based attacks  
Risk: Physical destruction of the device is the primary concern.

By adhering to these guidelines, you can ensure the safety and availability of critical database backups even in extreme scenarios
