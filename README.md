![alt text](BoB-banner.png)

## ⚠️ READ THIS FIRST — Disclaimer

Bank of Banks (BoB) is intentionally insecure software. It contains deliberate vulnerabilities so that students can learn how attacks work, how to detect them, and how to fix them.

- Do NOT deploy BoB on the public internet, on a production network, or on any network you do not fully control.
- Do NOT store real data in it. No real names, passwords, emails, payment card numbers, or account numbers. All data is fictitious.
- Do NOT reuse any real credentials while interacting with it.
"Bank of Banks" is a fictional institution. It has no affiliation with any real bank, financial institution, or company. Any resemblance to a real entity is coincidental.
- Only test systems you own or have explicit written permission to test. The techniques practiced here are illegal when used against systems without authorization (e.g., under the Polish Penal Code Art. 267–269b, the US CFAA, the UK Computer Misuse Act, and similar laws elsewhere).
- The author(s) accept no liability for misuse, damage, or any consequences arising from the use of this project. You run it at your own risk.

By using this project you agree to use it solely for lawful, ethical, educational purposes.

## About the Project

Bank of Banks (BoB) is a fictional online banking portal designed as a practice target for students learning offensive and defensive cybersecurity. It lives inside a fully isolated virtual lab and accompanies the lessons published on my YouTube channel (in Arabic).

![alt text](<network diagram.jpg>)

The goal is simple: give learners a realistic, safe, and legal environment where they can:

- Practice real attack techniques without risking real systems.
- Understand why vulnerabilities exist by seeing them in a realistic business application (a bank).
- Learn how those same attacks look from the defender's side: logs, alerts, detections, and mitigations.
- Bulid practical blue teaming skills and mindset, by understading how real attacks work. 

Rather than a collection of isolated, abstract challenges, BoB is a business-like application inside a small enterprise-style network, so students learn how individual weaknesses chain together in realistic scenarios.

## Learning Objectives

After working through the lab, students should be able to:

- Perform reconnaissance and enumeration (network, service, web, and host).
- Identify and exploit common web application vulnerabilities (aligned to the OWASP Top 10).
- Understand authentication, session management, and access control failures.
- Perform post-exploitation, privilege escalation, and lateral movement across Windows and Linux hosts.
- Recognize the attack paths between legacy and modern systems (e.g., unpatched Windows 7 vs. Windows Server 2019).
- Use Kali Linux tooling effectively and ethically.
- Read and write a clear penetration test report with risk ratings and remediation advice.
- Map attacker behavior to the MITRE ATT&CK framework.
- Switch to the defender's perspective: review logs, build detections, and harden systems.


## Network Isolation & Safety Requirements

Treat the following requirements as mandatory, not optional:

- Isolated subnet. Place every lab VM on a dedicated virtual network (host-only / internal network / dedicated VLAN) behind pfSense.
- Default-deny egress. Block all outbound traffic from the lab LAN by default. Allow only what you need (e.g., temporary updates), then close it again.
- No bridging to your real LAN. Never attach a lab VM directly to your home or corporate network.
- No inbound exposure. Do not port-forward or publish any lab service to the internet.
- Snapshots. Take a clean snapshot of every VM before you start. Revert after each exercise.
- Keep credentials fake. Use throwaway credentials unique to the lab.
- Separate hypervisor user / profile if possible, so a VM escape or mistake has limited blast radius.
- Document your setup (IP plan, credentials, firewall rules) so you can reproduce and audit it.

## Prerequisites

1. A hypervisor: VMware Workstation(my favorite)/Fusion/ESXi, VirtualBox, Proxmox, or similar.
2. Recommended minimum host resources: 16 GB RAM (32 GB preferred), 8+ CPU threads, and 150+ GB free disk space.
3. ISO/VM images for: pfSense, Kali Linux, CentOS, Windows Server 2019, Ubuntu Server, Windows 7 (use only properly licensed/evaluation media).
4. Basic comfort with Linux command line and networking (IP, subnets, ports, DNS).

## Blue Team / Defensive Exercises

BoB is just as useful for defenders:

- Collect logs from Apache, the OS, and pfSense while attacks are running.
- Forward logs to a SIEM/log platform of your choice and build searches and alerts for the attacks you observe.
- Map activity to MITRE ATT&CK techniques and note detection coverage and gaps.
- Tune firewall rules on pfSense and observe what the changes block.
- Harden and patch the vulnerable hosts, then re-run the attacks to confirm they fail.
- Write detection rules and test them against replayed attacks.
- Practice incident response: triage an alert, scope the compromise, contain, and document.

 ## Rules of Engagement

When using this lab, you agree to:

1. Stay inside the lab network at all times.
2. Use the lab only for learning and authorized practice.
3. Never point tools learned here at systems you don't own or lack written permission to test.
4. Report any real vulnerability you discover in the code or setup instructions of this project responsibly (see Contributing).
5. Do not expose the lab to the internet.
6. Do not use real personal data or real credentials.
7. Do not use this project for malicious, harmful, or illegal purposes.

## Contributing

Contributions that improve the educational value of BoB are welcome:

- New learning scenarios and walkthroughs
- Additional intentionally vulnerable features (documented!)
- Defensive/detection content and remediation guides
- Documentation, typo fixes, and setup improvements

Please open an issue to discuss larger changes before submitting a pull request. When adding a new vulnerability, include:

- A short description of the weakness
- The learning goal
- A hint for students
- A remediation note for the fix (or the blue team action item(s))

## Legal
- This project is provided "as is", without warranty of any kind, express or implied.
- It is distributed for educational and training purposes only.
- You are solely responsible for how you use it and for complying with all applicable laws and regulations.
- The author(s) and contributors are not liable for any damages or legal consequences arising from its use or misuse.
- All names, brands, and entities appearing in the application are fictitious and don't correspond to real entities or personal identities.

If this lab helped you learn something, share it, star the repo, and remember: learn it, practice it ethically, and defend with it.