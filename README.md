# HirePulse ATS

A lightweight, commercial-ready **Applicant Tracking System (ATS)** built with **Laravel**, **Tailwind CSS**, and **MySQL** for SMEs, HR teams, and recruitment agencies.

## Features
- **Candidate Pipeline:** Track applicants across `Applied`, `Screening`, `Interview 1`, `Interview 2`, `Offer Sent`, `Hired`, `KIV`, and `Rejected` stages.
- **Dynamic Follow-Up Activity Logs:** Record calls, WhatsApp messages, emails, and interviews with staff name, outcome, notes, and next follow-up date (automatically flags overdue/due-today callbacks).
- **Manual Candidate Intake (`+ Add Candidate`):** Register candidates directly from JobStreet, WhatsApp, walk-ins, or referrals with PDF/DOC resume uploads.
- **Public Application Portal (`/apply`):** Shareable intake form for candidates to apply online and upload resumes straight into the HR dashboard.
- **1-Click WhatsApp Outreach:** Pre-filled `wa.me` links for quick candidate follow-ups.
- **Printable Candidate Report (`/candidates/{id}/report`):** Clean, print-ready summary PDF view with full contact details and timestamped follow-up history.
- **Job Openings Manager:** Publish and remove open positions directly from the dashboard.
- **HR PIN Gate:** Simple session-based lock (`/dashboard` — default PIN: `2026`).

## Tech Stack
- **Backend:** Laravel (PHP 8.2+)
- **Frontend:** Blade + Tailwind CSS
- **Database:** MySQL (Laragon)

## Local Setup
1. Clone the repository:
   ```bash
   git clone [https://github.com/skasdev/hirepulse-ats.git](https://github.com/skasdev/hirepulse-ats.git)
   cd hirepulse-ats