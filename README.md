⚠️ **READ THIS FIRST — Disclaimer**

Bank of Banks (BoB) is intentionally insecure software. It contains deliberate vulnerabilities so that students can learn how attacks work, how to detect them, and how to fix them.

- Do NOT deploy BoB on the public internet, on a production network, or on any network you do not fully control.
- Do NOT store real data in it. No real names, passwords, emails, payment card numbers, or account numbers. All data is fictitious.
- Do NOT reuse any real credentials while interacting with it.
"Bank of Banks" is a fictional institution. It has no affiliation with any real bank, financial institution, or company. Any resemblance to a real entity is coincidental.
- Only test systems you own or have explicit written permission to test. The techniques practiced here are illegal when used against systems without authorization (e.g., under the Polish Penal Code Art. 267–269b, the US CFAA, the UK Computer Misuse Act, and similar laws elsewhere).
- The author(s) accept no liability for misuse, damage, or any consequences arising from the use of this project. You run it at your own risk.

By using this project you agree to use it solely for lawful, ethical, educational purposes.

**About the Project**

Bank of Banks (BoB) is a fictional online banking portal designed as a practice target for students learning offensive and defensive cybersecurity. It lives inside a fully isolated virtual lab and accompanies the lessons published on my YouTube channel.

The goal is simple: give learners a realistic, safe, and legal environment where they can:

Practice real attack techniques without risking real systems.
Understand why vulnerabilities exist by seeing them in a realistic business application (a bank).
Learn how those same attacks look from the defender's side: logs, alerts, detections, and mitigations.
Build the muscle memory of a complete assessment: recon → exploitation → post-exploitation → reporting → remediation.

Rather than a collection of isolated, abstract challenges, BoB is a business-like application inside a small enterprise-style network, so students learn how individual weaknesses chain together in realistic scenarios.

🧠 Learning Objectives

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


🔒 Network Isolation & Safety Requirements

Treat these as mandatory, not optional:

- Isolated subnet. Place every lab VM on a dedicated virtual network (host-only / internal network / dedicated VLAN) behind pfSense.
- Default-deny egress. Block all outbound traffic from the lab LAN by default. Allow only what you need (e.g., temporary updates), then close it again.
- No bridging to your real LAN. Never attach a lab VM directly to your home or corporate network.
- No inbound exposure. Do not port-forward or publish any lab service to the internet.
- Snapshots. Take a clean snapshot of every VM before you start. Revert after each exercise.
- Keep credentials fake. Use throwaway credentials unique to the lab.
- Separate hypervisor user / profile if possible, so a VM escape or mistake has limited blast radius.
- Document your setup (IP plan, credentials, firewall rules) so you can reproduce and audit it.
