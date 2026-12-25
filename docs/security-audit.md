---
title: "2.1 Cyber security audit and backend discovery report"
section: Discovery
order: 11
summary: Audit findings, technical details and conclusion.
---

Admin of the website couldn’t login. Username and password provided didn’t work. Cryptocriminals took control of the website completely.

1. Plugin Updates: All WordPress plugins have been updated to their latest versions.

2. PHP Version: The current PHP version is 7.4. While this is not the latest version, it is not an immediate concern at this time.

3. Backup Status: A backup was found on GoDaddy; however, it contains 45 instances of a virus in the website's source code. The malware file identified dates back to February 8, 2024.

4. Security Status: The current website does not exhibit any sneaky 'eval' calls, but there is at least one entry point through which malware files can potentially be created again. This entry point has been disabled, but there may be others present.

5. Theme Information: At the time of the backup, the website was utilizing the Divi theme https://www.elegantthemes.com/ (version 4.7.4), released in 2020. The most recent version, 4.27.2, was released in 2024. The current website has switched from the Divi theme to the Twenty Twenty-One theme. It is assumed this change occurred either after the WordPress version was updated or following the detection of malware.

6. Theme Reversion Attempts: Attempts to revert to the Divi theme resulted in multiple errors. While six issues have been resolved, the seventh error stems from a missing file that is absent in both the current and backed-up versions of the website.

## Technical details
Upon logging into the server through GoDaddy’s cPanel, we found that there was no SSH access available, as the server was configured like a typical shared hosting environment for WordPress. Content uploads had been handled using outdated FTP methods, which are less secure and more cumbersome. Additionally, the access credentials provided were outdated and unusable, and the only record of them was a printed copy on paper, making secure and efficient management challenging.

## Conclusion
Malware has corrupted files within the WordPress installation, particularly affecting those required by the Divi theme. We can attempt to download Divi theme version 4.7.4 to retrieve the missing files; however, if additional files that were previously added by other developers are missing, we may not have access to them.

Please provide any available documentation from previous developers, such as mockups, designs, functional specifications, or content for different pages. Since Divi is a premium theme, we also need to determine who made the purchase and downloaded the zip archive for installation on WordPress.

Alternatively, we can create a new website using WordPress. If you choose to use Divi, please confirm its accessibility in your Elegant Themes account at https://www.elegantthemes.com. Additionally, provide information regarding the desired content and design for the new site.
