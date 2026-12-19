/* i18n — offline language switcher for the portfolio.
   No network calls, no third-party services: dictionaries ship with the site,
   which keeps the "no third-party scripts" privacy promise intact.
   Keys are the English source strings (whitespace-normalized); values are
   plain text, or HTML when the English original had inline markup. English
   always comes from the DOM itself, so JS-off visitors read the original
   page and every language restores cleanly. Options enable themselves as
   their dictionary lands. */
(function () {
  "use strict";

  var ORDER = ["en", "bn", "hi", "ar", "es", "pt", "fr", "id", "ru"];
  var RTL = { ar: true };

  /* endonyms shown on the button (language names never translate) */
  var LANG_NAME = {
    en: "English", bn: "বাংলা", hi: "हिन्दी", ar: "العربية", es: "Español",
    pt: "Português", fr: "Français", id: "Bahasa Indonesia", ru: "Русский"
  };
  var langBtn = null;
  var langMenu = null;

  /* ---------- dictionaries ------------------------------------------- */
  var DICT = {
    bn: {
      /* --- runtime / JS-built strings --- */
      "Language": "ভাষা",
      "Sample": "নমুনা",
      "Primary": "প্রাথমিক",
      "Footer": "ফুটার",
      "Student": "ছাত্র",
      "Developer": "ডেভেলপার",
      "Sending…": "পাঠানো হচ্ছে…",
      "Thanks, your message has been sent.": "ধন্যবাদ, আপনার বার্তা পাঠানো হয়েছে।",
      "That didn’t go through — email me instead:": "বার্তাটি যায়নি — এর বদলে আমাকে ইমেইল করুন:",
      "{n} completed": "{n}টি সম্পন্ন",
      "{n} in progress": "{n}টি চলছে",
      "{n} coming soon": "{n}টি শীঘ্রই আসছে",
      "Title, provider or topic": "শিরোনাম, প্রদানকারী বা বিষয়",

      /* --- nav, buttons, labels --- */
      "Home": "হোম",
      "About": "পরিচয়",
      "About me": "আমার পরিচয়",
      "Projects": "প্রকল্প",
      "Courses": "কোর্স",
      "Education": "শিক্ষা",
      "Contact": "যোগাযোগ",
      "Menu": "মেনু",
      "Close": "বন্ধ করুন",
      "Skip to content": "কনটেন্টে যান",
      "Search": "খুঁজুন",
      "All": "সব",
      "All courses": "সব কোর্স",
      "All issuers": "সব প্রদানকারী",
      "All topics": "সব বিষয়",
      "All years": "সব বছর",
      "View projects": "প্রকল্প দেখুন",
      "Get in touch": "যোগাযোগ করুন",
      "GET IN TOUCH": "যোগাযোগ করুন",
      "Send a message": "বার্তা পাঠান",
      "Send message": "বার্তা পাঠান",
      "Message": "বার্তা",
      "Name": "নাম",
      "Email": "ইমেইল",
      "Print or save as PDF": "প্রিন্ট করুন বা PDF হিসেবে সংরক্ষণ করুন",
      "Leave this field empty": "এই ঘরটি খালি রাখুন",
      "Status": "অবস্থা",
      "Category": "বিভাগ",
      "Year": "বছর",
      "Result": "ফলাফল",
      "Role": "ভূমিকা",
      "Tools": "সরঞ্জাম",
      "Timeline": "টাইমলাইন",
      "Background": "পটভূমি",
      "Overview": "সংক্ষিপ্ত বিবরণ",
      "Questions": "প্রশ্ন",
      "Changes": "পরিবর্তন",
      "Location": "অবস্থান",
      "Languages": "ভাষা",
      "Facts": "তথ্য",
      "Certificates": "সার্টিফিকেট",
      "Certifications": "সার্টিফিকেশন",
      "Screenshots": "স্ক্রিনশট",
      "Using this site": "সাইট ব্যবহার",
      "Your choices": "আপনার অপশন",
      "Direct channels": "সরাসরি চ্যানেল",
      "External links": "বাহ্যিক লিংক",
      "External links & marketplaces": "বাহ্যিক লিংক ও মার্কেটপ্লেস",
      "On this page": "এই পাতায়",
      "Now and next": "এখন ও এরপর",
      "Recent courses": "সাম্প্রতিক কোর্স",
      "Most recent education": "সাম্প্রতিক শিক্ষা",
      "Learning snapshot": "শেখার ঝলক",
      "Selected projects": "নির্বাচিত প্রকল্প",
      "The short version": "সংক্ষিপ্ত সংস্করণ",
      "No warranties": "কোনো ওয়ারেন্টি নেই",
      "Content ownership": "কনটেন্ট মালিকানা",
      "Limitation of liability": "দায়বদ্ধতার সীমাবদ্ধতা",
      "Security": "নিরাপত্তা",
      "Privacy": "গোপনীয়তা",
      "Terms": "শর্তাবলি",
      "Privacy Policy": "গোপনীয়তা নীতি",
      "Terms & Conditions": "শর্তাবলি",
      "Pick whichever is easiest for you.": "যেটা আপনার সবচেয়ে সহজ, সেটি বেছে নিন।",
      "Back to the course": "কোর্সে ফিরে যান",
      "See the education record": "শিক্ষার রেকর্ড দেখুন",

      /* --- kickers / headings --- */
      "LEARNING LOG": "শেখার হিসাব",
      "LEARNING": "শেখা",
      "COMING SOON": "শীঘ্রই আসছে",
      "Coming soon": "শীঘ্রই আসছে",
      "THE FULL LIST": "পূর্ণ তালিকা",
      "THE BRIEF": "ব্রিফ",
      "THE WORK": "কাজ",
      "WHAT CAME OUT": "যা বেরিয়েছে",
      "THE WEB WORK": "ওয়েবের কাজ",
      "THE SHORT VERSION": "সংক্ষিপ্ত সংস্করণ",
      "IN SHORT": "সংক্ষেপে",
      "IN ORDER": "ক্রমানুসারে",
      "ACADEMIC RECORD": "শিক্ষাগত রেকর্ড",
      "SELECTED WORK": "নির্বাচিত কাজ",
      "BUILT AND WRITTEN": "নির্মিত ও রচিত",
      "CERTIFICATES": "সার্টিফিকেট",
      "FOR VERIFICATION": "যাচাইয়ের জন্য",
      "LEGAL": "আইনি",
      "PAGES": "পাতা",
      "Page not found": "পাতা পাওয়া যায়নি",
      "Web development": "ওয়েব ডেভেলপমেন্ট",
      "Study": "পড়াশোনা",
      "Personal": "ব্যক্তিগত",
      "Development": "ডেভেলপমেন্ট",
      "Front end": "ফ্রন্টএন্ড",
      "Front-end development": "ফ্রন্ট-এন্ড ডেভেলপমেন্ট",
      "Back end and performance": "ব্যাকএন্ড ও পারফরম্যান্স",
      "Full stack": "ফুল স্ট্যাক",
      "Full-Stack Web Development": "ফুল-স্ট্যাক ওয়েব ডেভেলপমেন্ট",
      "WordPress Development": "ওয়ার্ডপ্রেস ডেভেলপমেন্ট",
      "WordPress Development short course": "ওয়ার্ডপ্রেস ডেভেলপমেন্ট শর্ট কোর্স",
      "Introduction to Data Analysis": "ডেটা বিশ্লেষণের ভূমিকা",
      "Academic Writing": "একাডেমিক রচনা",
      "Academic writing": "একাডেমিক রচনা",
      "Data analysis": "ডেটা বিশ্লেষণ",
      "Spreadsheets": "স্প্রেডশিট",
      "Research and writing": "গবেষণা ও রচনা",
      "Writing and note-taking": "লেখা ও নোট-নেওয়া",
      "Design and development": "ডিজাইন ও ডেভেলপমেন্ট",
      "Web-development skills": "ওয়েব-ডেভেলপমেন্ট দক্ষতা",
      "The web-development years": "ওয়েব-ডেভেলপমেন্টের বছরগুলো",
      "SSC and HSC": "SSC ও HSC",
      "Incompleted": "অসম্পন্ন",
      "Completed, May 2026": "সম্পন্ন, মে ২০২৬",
      "Self-directed": "স্ব-নির্দেশিত",
      "Self-directed full-stack study": "স্ব-নির্দেশিত ফুল-স্ট্যাক পড়া",
      "Side project": "পার্শ্ব প্রকল্প",
      "Sample content": "নমুনা কনটেন্ট",
      "Sample Provider": "নমুনা প্রদানকারী",
      "Sample screenshots from the project.": "প্রকল্পের নমুনা স্ক্রিনশট।",
      "A small experiment.": "একটি ছোট পরীক্ষা।",
      "A short written project.": "একটি ছোট লিখিত প্রকল্প।",
      "A studio site with booking and a small shop.": "বুকিং ও ছোট দোকানসহ একটি স্টুডিও সাইট।",
      "A WooCommerce store on a custom theme.": "কাস্টম থিমে তৈরি একটি WooCommerce স্টোর।",
      "A WordPress agency site built with ACF Pro.": "ACF Pro দিয়ে তৈরি একটি ওয়ার্ডপ্রেস এজেন্সি সাইট।",
      "A static travel site in plain HTML, CSS and JavaScript.": "সাধারণ HTML, CSS ও JavaScript-এ তৈরি একটি স্ট্যাটিক ভ্রমণ সাইট。",
      "A six-month short course in WordPress development at Dhaka IT Institute.": "ঢাকা আইটি ইনস্টিটিউটে ওয়ার্ডপ্রেস ডেভেলপমেন্টের ছয় মাসের শর্ট কোর্স।",
      "Self-directed study of Node.js, PHP back end, MySQL and React.": "Node.js, PHP ব্যাকএন্ড, MySQL ও React-এর স্ব-নির্দেশিত পড়া।",
      "Working with spreadsheets, summaries and first charts.": "স্প্রেডশিট, সারসংক্ষেপ ও প্রথম চার্ট নিয়ে কাজ।",
      "Planning, drafting and referencing an academic piece.": "একাডেমিক নিবন্ধের পরিকল্পনা, খসড়া ও উৎসসংক্রান্ত কাজ।",
      "Microsoft Office Specialist (MOS) Excel — formulas, tables and charts.": "Microsoft Office Specialist (MOS) Excel — ফর্মুলা, টেবিল ও চার্ট।",
      "Reading, writing, listening and speaking practice for the IELTS test.": "IELTS পরীক্ষার জন্য পাঠ, লেখা, শ্রবণ ও কথোপকথনের অনুশীলন।",

      /* --- section subs, notes, short copy --- */
      "A living log of what I’ve finished and what’s planned next.": "যা শেষ করেছি আর এরপর যা করার পরিকল্পনা — সব এখানে।",
      "Filter by status or topic, or search by name.": "অবস্থা বা বিষয় অনুযায়ী ফিল্টার করুন, অথবা নাম দিয়ে খুঁজুন।",
      "Filter by category; every page covers the brief, the work and the result.": "বিভাগ অনুযায়ী ফিল্টার করুন; প্রতিটি পাতায় ব্রিফ, কাজ ও ফলাফল আছে।",
      "Filter by issuer and year.": "প্রদানকারী ও বছর অনুযায়ী ফিল্টার করুন।",
      "Everything on the list, completed or not.": "তালিকার সবকিছু, সম্পন্ন হোক বা নয়।",
      "What’s lined up after the finished courses.": "শেষ করা কোর্সের পরে যা অপেক্ষায় আছে।",
      "Courses taken so far, with certificates where they exist.": "এ পর্যন্ত নেওয়া কোর্স, যেখানে সার্টিফিকেট আছে তা সহ।",
      "Academic record, newest first.": "শিক্ষাগত রেকর্ড, নতুন আগে।",
      "Education and work, newest first.": "শিক্ষা ও কাজ, নতুন আগে。",
      "The essentials, at a glance.": "প্রয়োজনীয় সব, এক নজরে।",
      "The direct ways to reach me.": "আমার কাছে সরাসরি পৌঁছানোর উপায়।",
      "Name, email, message — all three required.": "নাম, ইমেইল, বার্তা — তিনটিই আবশ্যক।",
      "Open any card for the brief, the work and the result.": "ব্রিফ, কাজ ও ফলাফলের জন্য যেকোনো কার্ড খুলুন।",
      "No courses match that yet — try another status or topic, or clear the search.": "এখনও কোনো কোর্স মেলে নি — অন্য অবস্থা বা বিষয় চেষ্টা করুন, অথবা অনুসন্ধান মুছুন।",
      "Nothing in this category yet.": "এই বিভাগে এখনও কিছু নেই।",
      "Nothing in that combination — try another year or issuer.": "এই সমন্বয়ে কিছু নেই — অন্য বছর বা প্রদানকারী চেষ্টা করুন।",
      "That page isn’t here. It may have moved, or I may have renamed it. Nothing to see — but the record lives on.": "সেই পাতাটি এখানে নেই। হয়তো সরে গেছে, অথবা নাম বদলেছে। দেখার মতো কিছু নেই — তবু হিসাব টিকে আছে।",
      "Entries marked as samples show style and skill; they are not client deliverables. Course and certificate records are listed for information only.": "নমুনা চিহ্নিত এন্ট্রি শৈলী ও দক্ষতা দেখায়; এগুলো ক্রেতার কাজ নয়। কোর্স ও সার্টিফিকেটের তালিকা শুধু তথ্যের জন্য।",
      "Issuer for every certificate on file.": "ফাইলে থাকা প্রতিটি সার্টিফিকেটের প্রদানকারী।",
      "Course certificates and school-leaving certificates, kept here so they can be checked. The images are placeholders until the real files arrive.": "কোর্স সার্টিফিকেট ও স্কুল-ছাড়পত্র — যাচাই করার জন্য এখানে রাখা। আসল ফাইল না আসাপর্যন্ত ছবিগুলো স্থানধারক।",
      "Clear your browser data and they disappear. The site starts over as if nothing happened.": "ব্রাউজারের ডেটা মুছে ফেললে সেগুলো হারিয়ে যায়। সাইট যেন নতুন করে শুরু হয়।",
      "Your browser keeps three small flags for this site. They never leave your device:": "আপনার ব্রাউজার এই সাইটের জন্য তিনটি ছোট ফ্ল্যাগ রাখে। এগুলো কখনো আপনার ডিভাইস ছাড়ে না:",
      "You can block third-party fonts or clear this site's data whenever you like. Either way, the site keeps working.": "আপনি চাইলে তৃতীয় পক্ষের ফন্ট ব্লক করতে বা এই সাইটের ডেটা মুছে ফেলতে পারেন। যেভাবেই হোক, সাইট চলতে থাকে।",
      "If this policy changes, the page is updated in place with a new date at the top.": "নীতিটি পরিবর্তিত হলে পাতাটি এখানেই নতুন তারিখসহ আপডেট হয়।",
      "These terms may be updated in place, with a new date at the top of the page.": "এই শর্তাবলি পাতার উপরে নতুন তারিখসহ আপডেট হতে পারে।",
      "Last updated 17 December 2026.": "সর্বশেষ আপডেট ১৭ ডিসেম্বর ২০২৬।",
      "No cookies, no ads, no analytics. There is nothing to sign up for either. Nothing about you is collected or sold.": "কুকি নেই, বিজ্ঞাপন নেই, অ্যানালিটিক্স নেই। কিছুতে সাইনআপ করারও দরকার নেই। আপনার সম্পর্কে কিছুই সংগ্রহ বা বিক্রি হয় না।",
      "Pages may link outward, for example to my Fiverr profile. Once you leave this site, the destination's own policy applies.": "পাতাগুলো বাইরের দিকে লিংক দিতে পারে, যেমন আমার Fiverr প্রোফাইল। এখান থেকে বের হলে গন্তব্যস্থলের নিজস্ব নীতি প্রযোজ্য।",
      "When you contact me": "যখন আমার সাথে যোগাযোগ করেন",
      "Third parties that are contacted": "যোগাযোগ হয় এমন তৃতীয় পক্ষ",
      "Who I am, how I got here, and what I’m learning now.": "আমি কে, কীভাবে এখানে পৌঁছেছি, আর এখন কী শিখছি。",
      "I’m early in my career. Most of what’s on this site comes from the last couple of years of work and study.": "ক্যারিয়ারের শুরুতে আছি। এই সাইটের বেশিরভাগ কাজ গত কয়েক বছরের কাজ ও পড়াশোনার।",
      "I’m moving in a new direction, and the record of how I got here stays on this site.": "নতুন দিকে এগিয়ে যাচ্ছি, এখানে পৌঁছানো পর্যন্ত যাত্রার লেখাখানা এই সাইটে থেকে যায়।",
      "I’m moving in a new direction, and writing down what I learn as I go.": "নতুন দিকে এগিয়ে যাচ্ছি, পথে যা শিখছি তা লিখে রাখছি।",
      "Now I’m studying full-stack development on my own — Node.js, PHP back end, MySQL, React — and writing down what I learn as I go.": "এখন নিজে থেকে ফুল-স্ট্যাক ডেভেলপমেন্ট পড়ছি — Node.js, PHP ব্যাকএন্ড, MySQL, React — আর পথে যা শিখছি তা লিখে রাখছি।",
      "Things I’ve built and written, sorted into three categories: web development, study and personal. The entries below are samples for now; real ones replace them as I write them up.": "যা বানিয়েছি ও লিখেছি — তিন ভাগে: ওয়েব ডেভেলপমেন্ট, পড়াশোনা ও ব্যক্তিগত। নিচের এন্ট্রিগুলো এখন নমুনা; লেখা শেষ হলে আসলগুলো তার জায়গা নেবে।",
      "I’m Sheikh Sadman, a web developer from Dhaka, Bangladesh.": "আমি শেখ সাদমান, ঢাকা, বাংলাদেশ থেকে একজন ওয়েব ডেভেলপার।",
      "I’m Sheikh Sadman, a web developer from Dhaka, Bangladesh. Since 2025 I’ve built WordPress sites for clients on Fiverr, Upwork and direct clients: Elementor pages, WooCommerce shops, and speed work on sites that had grown heavy.": "আমি শেখ সাদমান, ঢাকা, বাংলাদেশ থেকে একজন ওয়েব ডেভেলপার। ২০২৫ সাল থেকে Fiverr, Upwork ও সরাসরি ক্লায়েন্টদের জন্য ওয়ার্ডপ্রেস সাইট বানিয়ে আসছি: Elementor পাতা, WooCommerce দোকান, আর ভারী হয়ে যাওয়া সাইটের স্পিডের কাজ।",
      "I built WordPress and front-end sites for clients on Fiverr and Upwork, and for people who found me directly. Now I’m studying full-stack development, and this site records what I’ve done and what I’ve learned.": "Fiverr ও Upwork-এর ক্লায়েন্ট এবং যারা আমাকে সরাসরি খুঁজে পেয়েছেন তাদের জন্য ওয়ার্ডপ্রেস ও ফ্রন্ট-এন্ড সাইট বানিয়েছি। এখন ফুল-স্ট্যাক ডেভেলপমেন্ট পড়ছি, আর এই সাইটে যা করেছি ও যা শিখেছি তার হিসাব রাখি।",
      "Most of my paid work has been WordPress — Elementor, WooCommerce, speed fixes — for clients on Fiverr and Upwork, plus direct clients.": "আমার পেইড কাজের বেশিরভাগ ওয়ার্ডপ্রেস — Elementor, WooCommerce, স্পিড ফিক্স — Fiverr ও Upwork-এর ক্লায়েন্টদের জন্য, সাথে সরাসরি ক্লায়েন্টও।",
      "Bengali (native), English (fluent), Spanish (basic)": "বাংলা (মাতৃভাষা), ইংরেজি (সাবলীল), স্প্যানিশ (মৌলিক)",
      "Dhaka, Bangladesh": "ঢাকা, বাংলাদেশ",
      "Dhaka, Bangladesh · Bengali (native), English (fluent), Spanish (basic)": "ঢাকা, বাংলাদেশ · বাংলা (মাতৃভাষা), ইংরেজি (সাবলীল), স্প্যানিশ (মৌলিক)",
      "Freelance WordPress and web developer": "ফ্রিল্যান্স ওয়ার্ডপ্রেস ও ওয়েব ডেভেলপার",
      "Freelance WordPress and front-end development since 2025": "২০২৫ সাল থেকে ফ্রিল্যান্স ওয়ার্ডপ্রেস ও ফ্রন্ট-এন্ড ডেভেলপমেন্ট",
      "Freelance client work, mostly WordPress.": "ফ্রিল্যান্স ক্লায়েন্টের কাজ, বেশিরভাগ ওয়ার্ডপ্রেস।",
      "Fiverr, Upwork, direct clients": "Fiverr, Upwork, সরাসরি ক্লায়েন্ট",
      "Web developer from Dhaka, Bangladesh — WordPress and front-end work, now studying full-stack development.": "ঢাকা, বাংলাদেশ থেকে ওয়েব ডেভেলপার — ওয়ার্ডপ্রেস ও ফ্রন্ট-এন্ডের কাজ, এখন ফুল-স্ট্যাক ডেভেলপমেন্ট পড়ছি।",
      "Web developer in Dhaka, Bangladesh.": "ঢাকা, বাংলাদেশের ওয়েব ডেভেলপার।",
      "Dhaka IT Institute · 6 months · Completed June 2025": "Dhaka IT Institute · ৬ মাস · জুন ২০২৫-এ সম্পন্ন",
      "Dhaka IT Institute · 6 months · June 2025": "Dhaka IT Institute · ৬ মাস · জুন ২০২৫",
      "Dhaka IT Institute, 6 months": "Dhaka IT Institute, ৬ মাস",
      "Self-directed · 2025 onward": "স্ব-নির্দেশিত · ২০২৫ সাল থেকে",
      "2025 onward": "২০২৫ সাল থেকে",
      "June 2025": "জুন ২০২৫",
      "March 2025": "মার্চ ২০২৫",
      "November 2024": "নভেম্বর ২০২৪",
      "Sample Provider · Completed March 2025": "নমুনা প্রদানকারী · মার্চ ২০২৫-এ সম্পন্ন",
      "Sample Provider · Completed November 2024": "নমুনা প্রদানকারী · নভেম্বর ২০২৪-এ সম্পন্ন",
      "Sample Provider · Planned for 2027": "নমুনা প্রদানকারী · ২০২৭-এর জন্য পরিকল্পিত",
      "SSC at Government Rupnagar Model School and College (completed); HSC at Ahsania Mission College, Dhaka (incompleted)": "SSC — Government Rupnagar Model School and College (সম্পন্ন); HSC — Ahsania Mission College, ঢাকা (অসম্পন্ন)",
      "Credential ID: SAMPLE-0001": "ক্রেডেনশিয়াল আইডি: SAMPLE-0001",
      "Credential ID: SAMPLE-0002": "ক্রেডেনশিয়াল আইডি: SAMPLE-0002",
      "Credential ID: SAMPLE-0003": "ক্রেডেনশিয়াল আইডি: SAMPLE-0003",
      "Credential ID: SAMPLE-0004": "ক্রেডেনশিয়াল আইডি: SAMPLE-0004",
      "Certificate or transcript — HSC (placeholder)": "সার্টিফিকেট বা ট্রান্সক্রিপ্ট — HSC (স্থানধারক)",
      "Certificate or transcript — SSC (placeholder)": "সার্টিফিকেট বা ট্রান্সক্রিপ্ট — SSC (স্থানধারক)",
      "HTML and CSS, JavaScript": "HTML ও CSS, JavaScript",
      "PHP, speed optimisation": "PHP, স্পিড অপটিমাইজেশন",
      "WooCommerce, custom theme": "WooCommerce, কাস্টম থিম",
      "Built flexible page layouts the office staff can reorder.": "অফিসের কর্মীরা যেন পাতাগুলো সাজাতে পারেন — নমনীয় পাতা বিন্যাস তৈরি করেছি।",
      "Built formulas from SUM up to lookups.": "SUM থেকে লুকআপ — সব ধরনের ফর্মুলা তৈরি করেছি।",
      "Built summary tables and a first chart.": "সারসংক্ষেপ টেবিল ও প্রথম চার্ট তৈরি করেছি।",
      "Built the main pages in Elementor Pro — home, treatments, about, contact.": "Elementor Pro দিয়ে মূল পাতাগুলো বানিয়েছি — হোম, চিকিৎসা, পরিচয়, যোগাযোগ।",
      "Built the smallest version that could prove or disprove it.": "প্রমাণ বা খণ্ডন করার মতো সবচেয়ে ছোট সংস্করণটি বানিয়েছি।",
      "Checked keyboard navigation and screen-reader basics before handover.": "হস্তান্তরের আগে কীবোর্ড নেভিগেশন ও স্ক্রিন-রিডারের মৌলিক বিষয় যাচাই করেছি।",
      "Cleaned a small spreadsheet until it made sense.": "অর্থবোধ না হওয়া পর্যন্ত ছোট স্প্রেডশিট পরিষ্কার করেছি।",
      "Compressed the images and checked the load time.": "ছবি সংকুচিত করে লোড সময় যাচাই করেছি।",
      "Designed product and category pages to fit the shop’s look.": "দোকানের চেহারার সাথে মানানসই পণ্য ও বিভাগের পাতা ডিজাইন করেছি।",
      "Drafted, cut and reordered until the argument held.": "যুক্তিটি টিকে যাওয়া পর্যন্ত খসড়া, কাটছাঁট আর পুনর্বিন্যাস করেছি।",
      "Formatted tables so they stay readable.": "টেবিল এমনভাবে সাজিয়েছি যেন পড়া সহজ থাকে।",
      "Added the gallery and form validation in plain JavaScript.": "সাধারণ JavaScript দিয়ে গ্যালারি ও ফর্ম যাচাই যোগ করেছি।",
      "Kept the theme small so WordPress updates stay simple.": "থিম ছোট রেখেছি যেন ওয়ার্ডপ্রেস আপডেট সহজ থাকে।",
      "Kept what worked and deleted the rest.": "যা কাজ করেছিল রেখে বাকিটা মুছে দিয়েছি।",
      "Made a chart that updates with the data.": "ডেটার সাথে আপডেট হওয়া একটি চার্ট তৈরি করেছি।",
      "Narrowed a broad topic into one question worth answering.": "বিশাল বিষয়কে উত্তর দেওয়ার মতো একটি প্রশ্নে সরিয়েছি।",
      "New case studies go up without a developer: fill in the fields, publish, done.": "ডেভেলপার ছাড়াই নতুন কেস স্টাডি যায়: ঘরগুলো পূরণ করুন, প্রকাশ করুন, শেষ।",
      "Practised speaking questions out loud.": "কথোপকথনের প্রশ্ন উচ্চস্বরে অনুশীলন করেছি।",
      "Ran the checkout on a phone before calling it finished.": "শেষ বলার আগে ফোনে চেকআউট চালিয়েছি।",
      "Referenced sources in one consistent style.": "একটি ধারাবাহিক শৈলীতে উৎস উল্লেখ করেছি।",
      "Registered custom fields for case studies, services and team members.": "কেস স্টাডি, সেবা ও দলীয় সদস্যদের জন্য কাস্টম ফিল্ড নিবন্ধন করেছি।",
      "Rewrote the sections that didn’t hold.": "যে অংশগুলো টিকেনি সেগুলো নতুন করে লিখেছি।",
      "Set up WordPress with a child theme so future updates don’t wipe the custom work.": "কাস্টম কাজ না মুছে যাওয়ার জন্য চাইল্ড থিমসহ ওয়ার্ডপ্রেস সেটআপ করেছি।",
      "Set up shipping, tax and payment pages.": "শিপিং, কর ও পেমেন্টের পাতা সেটআপ করেছি।",
      "Sketched the idea in a page of notes.": "এক পাতা নোটে আইডিয়াটি এঁকেছি।",
      "Styled them with one stylesheet and a few breakpoints.": "একটি স্টাইলশিট ও কয়েকটি ব্রেকপয়েন্টে সাজিয়েছি।",
      "Timed practice for the reading and listening sections.": "পাঠ ও শ্রবণের অংশের সময়-নির্ধারিত অনুশীলন।",
      "Took notes from a few sources and kept the citations straight.": "কয়েকটি উৎস থেকে নোট নিয়ে উল্লেখগুলো সোজা রেখেছি।",
      "Turned a broad topic into a clear argument.": "বিশাল বিষয়কে স্পষ্ট যুক্তিতে বদলেছি।",
      "Went through every page on a phone and fixed what broke.": "ফোনে প্রতিটি পাতা দিয়ে যাচাই করে যা ভেঙেছিল ঠিক করেছি।",
      "Wired up WooCommerce for products, cart and checkout.": "পণ্য, কার্ট ও চেকআউটের জন্য WooCommerce সেটআপ করেছি।",
      "Wrote Task 1 and Task 2 answers to a plan.": "পরিকল্পনা মতো Task 1 ও Task 2-এর উত্তর লিখেছি।",
      "Wrote a small custom theme around WooCommerce.": "WooCommerce-এর চারপাশে ছোট কাস্টম থিম লিখেছি।",
      "Wrote down what the numbers showed.": "সংখ্যাগুলো যা দেখাচ্ছিল তা লিখেছি।",
      "Wrote the pages as semantic HTML.": "পাতাগুলো সিম্যান্টিক HTML হিসেবে লিখেছি।",
      "A marketing site with no database behind it: destination pages, a gallery, an enquiry form. This sample describes the static version — quick to load, cheap to host, easy to hand over.": "ডাটাবেস ছাড়া একটি মার্কেটিং সাইট: গন্তব্য পাতা, একটি গ্যালারি এবং একটি অনুসন্ধান ফর্ম। এই নমুনা বর্ণনাটি স্ট্যাটিক সংস্করণ নিয়ে — দ্রুত লোড হয়, চালানো সস্তা, হস্তান্তর সহজ।",
      "A store the owner can run day to day: add products, adjust stock and answer orders from the WooCommerce dashboard.": "মালিক প্রতিদিন চালাতে পারেন এমন একটি স্টোর: পণ্য যোগ করুন, স্টক সামলান, অর্ডারের উত্তর দিন — সবই WooCommerce ড্যাশবোর্ড থেকে।",
      "A throwaway build made to test one idea before deciding whether it was worth anything. The sample text here describes the usual shape of such an experiment.": "একটা আইডিয়া যাচাই করার জন্য তৈরি একটি অস্থায়ী নির্মাণ। এখানকার নমুনা লেখাটি তার সাধারণ গঠন বর্ণনা করে।",
      "A wellness studio needs one place for visitors to read about treatments, book a time and buy a few products. This sample page describes a build like that: WordPress underneath, Elementor Pro for the pages, WooCommerce for the shop.": "একটি ওয়েলনেস স্টুডিওর দর্শনার্থীদের জন্য চিকিৎসা পড়া, সময় বুকিং আর কয়েকটি পণ্য কেনার এক জায়গা দরকার। এই নমুনা পাতাটি এমন একটি নির্মাণ বর্ণনা করে: ভিতরে ওয়ার্ডপ্রেস, পাতার জন্য Elementor Pro, দোকানের জন্য WooCommerce।",
      "A written piece on a topic I was studying: a question, a handful of sources, an argument, a conclusion. It exists to practise structure — this sample page stands in for the real one.": "যে বিষয়টি আমি পড়ছিলাম তার একটি লিখিত নিবন্ধ: একটি প্রশ্ন, কয়েকটি উৎস, একটি যুক্তি, একটি সিদ্ধান্ত। গঠন অনুশীলনের জন্য এটি আছে — এই নমুনা পাতাটি আসলটির বিকল্প হিসেবে বসে আছে।",
      "An agency site where case studies, team members and services repeat in different orders. This sample describes a build that uses Advanced Custom Fields so that content stays editable without touching the theme.": "এমন একটি এজেন্সি সাইট যেখানে কেসস্টাডি, দলীয় সদস্য ও সেবা বিভিন্ন ক্রমে বারবার আসে। এই নমুনাটি Advanced Custom Fields ব্যবহার করে এমন নির্মাণ বর্ণনা করে, যেখানে থিম না ছোঁয়াই কনটেন্ট সম্পাদনাযোগ্য থাকে।",
      "An online boutique needs product pages that load quickly and a checkout that doesn’t get in the way. This sample describes a store built on a custom theme rather than a page builder — fewer plugins, tighter control.": "একটি অনলাইন বুটিকের দ্রুত লোড হওয়া পণ্যপাতা আর বাধাহীন চেকআউট দরকার। এই নমুনাটি পেজ বিল্ডার নয়, কাস্টম থিমে তৈরি একটি স্টোর বর্ণনা করে — কম প্লাগইন, বেশি নিয়ন্ত্রণ।",
      "An answer — keep going, or stop. Either way, a day spent learning by making.": "একটি উত্তর — এগিয়ে যান, বা থেমে যান। যেভাবেই হোক, বানিয়ে শেখার একদিন।",
      "A finished write-up, and a clearer idea of how long research actually takes.": "শেষ করা একটি লিখিত প্রকল্প, আর গবেষণায় আসলে কতসময় লাগে তার স্পষ্ট ধারণা।",

      /* --- long paragraphs (legal, privacy, contact) --- */
      "The site is provided “as is”. It is kept accurate and available in good faith, but neither is guaranteed. Nothing here is professional advice or a binding offer. Projects are agreed separately, wherever they happen.": "সাইটটি “যেমন আছে, তেমনই” দেওয়া হয়। ভালো বিশ্বাসে সঠিক ও চালু রাখার চেষ্টা করা হয়, তবে কোনোটাই নিশ্চিত নয়। এখানকার কোনো লেখা পেশাদার পরামর্শ বা বাধ্যতামূলক প্রস্তাব নয়। প্রকল্প আলাদা করে মেনে নেওয়া হয় — যেকোনো জায়গায় হোক।",
      "The site links out to services like Fiverr, WhatsApp, Telegram, LinkedIn and GitHub for convenience. Their own terms apply to anything you do there. Work arranged through the linked Fiverr profile, for example, falls under Fiverr's terms.": "সুবিধার জন্য সাইট Fiverr, WhatsApp, Telegram, LinkedIn ও GitHub-এর মতো সেবায় বাইরের লিংক দেয়। সেখানে আপনি যা করবেন তার নিজস্ব শর্ত প্রযোজ্য। যেমন, লিংক করা Fiverr প্রোফাইলের মাধ্যমে ঠিক হওয়া কাজ Fiverr-এর শর্তাবলির আওতায় পড়ে।",
      "This is Sheikh Sadman's personal portfolio. You're welcome to browse, read, and share links to it. By using the site you agree to these terms.": "এটি শেখ সাদমানের ব্যক্তিগত পোর্টফোলিও। পড়া ও লিংক শেয়ার করা স্বাগত। সাইটটি ব্যবহার করলে আপনি এই শর্তাবলিতে সম্মত হন।",
      "To the fullest extent permitted by law, use of this site and of any site linked from it is at your own risk.": "আইনে অনুমোদিত সর্বোচ্চ পরিসরে, এই সাইট বা এখান থেকে লিংক কোনো সাইট ব্যবহারের ঝুঁকি আপনার।",
      "The studio can change text, prices and opening hours without calling a developer. Bookings and orders arrive in WordPress, where the staff already work.": "স্টুডিও ডেভেলপার না ডেকেই লেখা, দাম ও খোলার সময় বদলাতে পারে। বুকিং ও অর্ডার ওয়ার্ডপ্রেসে আসে, যেখানে কর্মীরা ইতিমধ্যেই কাজ করেন。",
      "Static files host anywhere, cost almost nothing to run and don’t need patching. The form sends enquiries to an inbox the owner already checks.": "স্ট্যাটিক ফাইল যেকোনো জায়গায় হোস্ট হয়, চালানো প্রায় বিনামূল্যে, প্যাচও লাগে না। ফর্মের বার্তা সরাসরি সেই ইনবক্সে যায় যেখানে মালিক ইতিমধ্যেই দেখেন।",
      "ss-scroll-progress: remembers the reading-progress bar position.": "<code>ss-scroll-progress</code>: পড়ার-অগ্রগতি বারের অবস্থা মনে রাখে।",
      "ss-reduced-motion: remembers your reduced-motion preference for the site.": "<code>ss-reduced-motion</code>: সাইটের জন্য আপনার reduced-motion পছন্দ মনে রাখে।",
      "ss-intro: makes the short intro animation play once per browser tab.": "<code>ss-intro</code>: ছোট ইন্ট্রো অ্যানিমেশনটি ব্রাউজার ট্যাবে একবারই চালায়।",
      "Only two outside services hear from a page load. Google Fonts (fonts.googleapis.com, fonts.gstatic.com) serves the type you are reading, which sends your IP to Google — their privacy policy covers that. Vercel hosts the site and keeps ordinary server logs, covered by Vercel's policy.": "পাতা লোড হলে দুটি বাহ্যিক সেবা জানতে পারে। <strong>Google Fonts</strong> (fonts.googleapis.com, fonts.gstatic.com) আপনার পড়া হরফ সরবরাহ করে, যা আপনার IP Google-কে পাঠায় — এর ব্যাপারে তাদের <a href=\"https://policies.google.com/privacy\" rel=\"noopener\">গোপনীয়তা নীতি</a> প্রযোজ্য। <strong>Vercel</strong> সাইটটি হোস্ট করে ও সাধারণ সার্ভার লগ রাখে, যা <a href=\"https://vercel.com/legal/privacy-policy\" rel=\"noopener\">Vercel-এর নীতি</a>-এর আওতায়।",
      "The channels on the contact page (WhatsApp, Telegram, email, LinkedIn, GitHub) are run by those companies. Anything you send goes through their own privacy policies. I only ever see what you choose to send.": "<a href=\"/contact\">যোগাযোগ পাতার</a> চ্যানেলগুলো (WhatsApp, Telegram, ইমেইল, LinkedIn, GitHub) সংশ্লিষ্ট কোম্পানিই চালায়। আপনি যা পাঠাবেন তার উপর তাদের নিজস্ব গোপনীয়তা নীতি প্রযোজ্য। আপনি যা পাঠাতে চান তাই-ই আমি দেখি।",
      "The site is served over HTTPS and ships a strict Content-Security-Policy: scripts run only from this origin or an exact hash, never inline. It also sends clickjacking, MIME-sniffing and permissions headers, plus HSTS. No accounts, no cookies, no third-party scripts. The message form posts to Web3Forms, which forwards your name, email and message to me; it carries a honeypot against bots. Found a problem? Report it through the contact page or the repository's security policy.": "সাইটটি HTTPS-এ চলে এবং কড়া Content-Security-Policy পাঠায়: স্ক্রিপ্ট শুধু এই উৎস বা সুনির্দিষ্ট হ্যাশ থেকে চলে, কখনো ইনলাইনে নয়। ক্লিকজ্যাকিং, MIME-sniffing ও permissions হেডার, সাথে HSTS-ও যায়। অ্যাকাউন্ট নেই, কুকি নেই, তৃতীয় পক্ষের স্ক্রিপ্ট নেই। বার্তার ফর্ম Web3Forms-এ যায়, যা আপনার নাম, ইমেইল ও বার্তা আমার কাছে পৌঁছে দেয়; বটের বিরুদ্ধে এতে হনিপট আছে। সমস্যা পেয়েছেন? <a href=\"/contact\">যোগাযোগ পাতা</a> অথবা রিপোজিটরির <a href=\"https://github.com/MR-SHEIKH123/Sheikh-Sadman/security/policy\" target=\"_blank\" rel=\"noopener noreferrer\">নিরাপত্তা নীতি</a> দিয়ে জানান।",
      "Ask through the contact page.": "<a href=\"/contact\">যোগাযোগ পাতা</a> থেকে জিজ্ঞাসা করুন。",
      "Questions, corrections, or a project in mind? Get in touch.": "প্রশ্ন, সংশোধন, বা মাথায় কোনো প্রকল্প? <a href=\"/contact\">যোগাযোগ করুন</a>।",
      "Prefer email? Write to hello@sadman.dev directly.": "ইমেইল পছন্দ? সরাসরি <a href=\"mailto:hello@sadman.dev\">hello@sadman.dev</a>-এ লিখুন।",
      "The web work so far: many web projects completed over the years, and a good rating earned on Fiverr and Upwork — both platforms I’ve since moved on from. Most of it was WordPress; some of it was plain HTML, CSS and JavaScript when a page builder would have been overkill.": "এ পর্যন্ত ওয়েবের কাজ: বছরের পর বছর অনেক ওয়েব প্রকল্প সম্পন্ন, আর <a href=\"https://www.fiverr.com/sheikhsadman451/\" target=\"_blank\" rel=\"noopener noreferrer\">Fiverr</a> ও Upwork-এ ভালো রেটিং অর্জন — দুই প্ল্যাটফর্মই এখন আমি ছেড়ে দিয়েছি। বেশিরভাগ ছিল ওয়ার্ডপ্রেস; পেজ বিল্ডার বেশি হয়ে যেত না এমন কিছু কাজ সাধারণ HTML, CSS ও JavaScript-এ।",
      "Most of the project work so far has been web development — many projects completed over the years, with a good rating earned on Fiverr and Upwork. I’ve since moved on from both platforms.": "এ পর্যন্ত প্রকল্পের কাজের বেশিরভাগ ওয়েব ডেভেলপমেন্ট — বছরের পর বছর অনেক প্রকল্প সম্পন্ন, আর <a href=\"https://www.fiverr.com/sheikhsadman451/\" target=\"_blank\" rel=\"noopener noreferrer\">Fiverr</a> ও Upwork-এ ভালো রেটিং অর্জন। দুই প্ল্যাটফর্মই এখন ছেড়ে দিয়েছি।",
      "Unless a page says otherwise, the writing, design and code are © 2026 Sheikh Sadman. Third-party assets (icons, fonts, imagery) are open-licensed and credited in the repository's assets/README.md.": "অন্যথা না বলা পর্যন্ত লেখা, ডিজাইন ও কোড © ২০২৬ Sheikh Sadman। তৃতীয় পক্ষের অ্যাসেট (আইকন, ফন্ট, ছবি) ওপেন-লাইসেন্সড এবং রিপোজিটরির <code>assets/README.md</code>-এ কৃতিত্বসহ তালিকাভুক্ত।",

      /* --- home stats (div labels) --- */
      "Many": "অনেক",
      "Good": "ভালো",
      "Projects completed": "প্রকল্প সম্পন্ন",
      "Fiverr & Upwork rating (moved on)": "Fiverr ও Upwork রেটিং (ছেড়ে দিয়েছি)",

      /* --- resume / education / cert rows (inline <b>) --- */
      "HSC — Ahsania Mission College, Dhaka (incompleted)": "<b>HSC</b> — Ahsania Mission College, ঢাকা (অসম্পন্ন)",
      "SSC — Government Rupnagar Model School and College, Dhaka": "<b>SSC</b> — Government Rupnagar Model School and College, ঢাকা",
      "WordPress Development — Dhaka IT Institute, 6 months · Completed June 2025": "<b>ওয়ার্ডপ্রেস ডেভেলপমেন্ট</b> — Dhaka IT Institute, ৬ মাস · জুন ২০২৫-এ সম্পন্ন",
      "Full-Stack Web Development — Self-directed, 2025 onward · Completed": "<b>ফুল-স্ট্যাক ওয়েব ডেভেলপমেন্ট</b> — স্ব-নির্দেশিত, ২০২৫ সাল থেকে · সম্পন্ন",
      "Introduction to Data Analysis — Sample Provider · Completed March 2025": "<b>ডেটা বিশ্লেষণের ভূমিকা</b> — নমুনা প্রদানকারী · মার্চ ২০২৫-এ সম্পন্ন",
      "Academic Writing — Sample Provider · Completed November 2024": "<b>একাডেমিক রচনা</b> — নমুনা প্রদানকারী · নভেম্বর ২০২৪-এ সম্পন্ন",
      "MOS Excel — Sample Provider · Planned": "<b>MOS Excel</b> — নমুনা প্রদানকারী · পরিকল্পিত",
      "IELTS — Sample Provider · Planned": "<b>IELTS</b> — নমুনা প্রদানকারী · পরিকল্পিত",
      "WordPress Development — Dhaka IT Institute · June 2025": "<b>ওয়ার্ডপ্রেস ডেভেলপমেন্ট</b> — Dhaka IT Institute · জুন ২০২৫",
      "Full-Stack Web Development — Self-directed": "<b>ফুল-স্ট্যাক ওয়েব ডেভেলপমেন্ট</b> — স্ব-নির্দেশিত",
      "Introduction to Data Analysis — Sample Provider · March 2025 · SAMPLE-0001": "<b>ডেটা বিশ্লেষণের ভূমিকা</b> — নমুনা প্রদানকারী · মার্চ ২০২৫ · SAMPLE-0001",
      "Academic Writing — Sample Provider · November 2024 · SAMPLE-0002": "<b>একাডেমিক রচনা</b> — নমুনা প্রদানকারী · নভেম্বর ২০২৪ · SAMPLE-0002",
      "MOS Excel — Sample Provider · SAMPLE-0003": "<b>MOS Excel</b> — নমুনা প্রদানকারী · SAMPLE-0003",
      "IELTS — Sample Provider · SAMPLE-0004": "<b>IELTS</b> — নমুনা প্রদানকারী · SAMPLE-0004",
      "Bloom Wellness Studio · Web development · A studio site with booking and a small shop.": "<b>Bloom Wellness Studio</b> · ওয়েব ডেভেলপমেন্ট · বুকিং ও ছোট দোকানসহ একটি স্টুডিও সাইট।",
      "Sample Research Write-up · Study · A short written project.": "<b>Sample Research Write-up</b> · পড়াশোনা · একটি ছোট লিখিত প্রকল্প।",
      "Sample Side Project · Personal · A small experiment.": "<b>Sample Side Project</b> · ব্যক্তিগত · একটি ছোট পরীক্ষা।",

      /* --- arrow links (structure preserved) --- */
      "Return home →": "হোমে ফিরে যান <span aria-hidden=\"true\">→</span>",
      "Direct message →": "সরাসরি বার্তা <span aria-hidden=\"true\">→</span>",
      "All projects →": "সব প্রকল্প <span aria-hidden=\"true\">→</span>",
      "All education →": "সব শিক্ষা <span aria-hidden=\"true\">→</span>",
      "All courses →": "সব কোর্স <span aria-hidden=\"true\">→</span>",
      "See all certificates →": "সব সার্টিফিকেট দেখুন <span aria-hidden=\"true\">→</span>",
      "More about me →": "আরও পরিচয় <span aria-hidden=\"true\">→</span>",

      /* --- prev / next project navigation --- */
      "Next: Apex Consulting Agency →": "পরবর্তী: Apex Consulting Agency →",
      "Next: Sample Research Write-up →": "পরবর্তী: Sample Research Write-up →",
      "Next: Sample Side Project →": "পরবর্তী: Sample Side Project →",
      "Next: TravelCo Website →": "পরবর্তী: TravelCo Website →",
      "Next: Urban Boutique Store →": "পরবর্তী: Urban Boutique Store →",
      "← Previous: Apex Consulting Agency": "← পূর্ববর্তী: Apex Consulting Agency",
      "← Previous: Bloom Wellness Studio": "← পূর্ববর্তী: Bloom Wellness Studio",
      "← Previous: Sample Research Write-up": "← পূর্ববর্তী: Sample Research Write-up",
      "← Previous: TravelCo Website": "← পূর্ববর্তী: TravelCo Website",
      "← Previous: Urban Boutique Store": "← পূর্ববর্তী: Urban Boutique Store",
      "What stays in your browser": "আপনার ব্রাউজারে যা থাকে",
      "Worked through Node.js, PHP back end, MySQL and React in my own time.": "নিজ সময়ে Node.js, PHP ব্যাকএন্ড, MySQL ও React পড়েছি।",
      "Completed": "সম্পন্ন",
      "What I did": "যা করেছি",
      "Institution": "প্রতিষ্ঠান",
      "contact page": "যোগাযোগ পাতা",
      "privacy policy": "গোপনীয়তা নীতি",
      "security policy": "নিরাপত্তা নীতি",
      "Vercel's policy": "Vercel-এর নীতি",
      "What the build produced.": "নির্মাণটি যা দিয়েছে।",
      "The tools used and the work done.": "ব্যবহৃত সরঞ্জাম ও করা কাজ।",
      "What the project needed, in one paragraph.": "এক অনুচ্ছেদে প্রকল্পটির কী দরকার ছিল।",
    },
    hi: {
      "Language": "भाषा",
      "Sample": "नमूना",
      "Primary": "प्राथमिक",
      "Footer": "फ़ुटर",
      "Student": "छात्र",
      "Developer": "डेवलपर",
      "Sending…": "भेजा जा रहा है…",
      "Thanks, your message has been sent.": "धन्यवाद, आपका संदेश भेज दिया गया है।",
      "That didn’t go through — email me instead:": "संदेश नहीं पहुँचा — इसके बजाय मुझे ईमेल करें:",
      "{n} completed": "{n} पूर्ण",
      "{n} in progress": "{n} जारी",
      "{n} coming soon": "{n} जल्द आ रहे हैं",
      "Title, provider or topic": "शीर्षक, प्रदाता या विषय",
      "Home": "होम",
      "About": "परिचय",
      "About me": "मेरा परिचय",
      "Projects": "प्रोजेक्ट",
      "Courses": "कोर्स",
      "Education": "शिक्षा",
      "Contact": "संपर्क",
      "Menu": "मेनू",
      "Close": "बंद करें",
      "Skip to content": "सामग्री पर जाएँ",
      "Search": "खोजें",
      "All": "सभी",
      "All courses": "सभी कोर्स",
      "All issuers": "सभी जारीकर्ता",
      "All topics": "सभी विषय",
      "All years": "सभी वर्ष",
      "View projects": "प्रोजेक्ट देखें",
      "Get in touch": "संपर्क करें",
      "GET IN TOUCH": "संपर्क करें",
      "Send a message": "संदेश भेजें",
      "Send message": "संदेश भेजें",
      "Message": "संदेश",
      "Name": "नाम",
      "Email": "ईमेल",
      "Print or save as PDF": "प्रिंट करें या PDF के रूप में सहेजें",
      "Leave this field empty": "इस खाने को खाली छोड़ें",
      "Status": "स्थिति",
      "Category": "श्रेणी",
      "Year": "वर्ष",
      "Result": "परिणाम",
      "Role": "भूमिका",
      "Tools": "उपकरण",
      "Timeline": "समयरेखा",
      "Background": "पृष्ठभूमि",
      "Overview": "संक्षिप्त विवरण",
      "Questions": "प्रश्न",
      "Changes": "बदलाव",
      "Location": "स्थान",
      "Languages": "भाषाएँ",
      "Facts": "तथ्य",
      "Certificates": "प्रमाणपत्र",
      "Certifications": "प्रमाणन",
      "Screenshots": "स्क्रीनशॉट",
      "Using this site": "साइट का उपयोग",
      "Your choices": "आपके विकल्प",
      "Direct channels": "प्रत्यक्ष चैनल",
      "External links": "बाहरी लिंक",
      "External links & marketplaces": "बाहरी लिंक और मार्केटप्लेस",
      "On this page": "इस पेज पर",
      "Now and next": "अब और आगे",
      "Recent courses": "हाल के कोर्स",
      "Most recent education": "नवीनतम शिक्षा",
      "Learning snapshot": "सीखने का सार",
      "Selected projects": "चुने हुए प्रोजेक्ट",
      "The short version": "संक्षिप्त रूप",
      "No warranties": "कोई वारंटी नहीं",
      "Content ownership": "सामग्री का स्वामित्व",
      "Limitation of liability": "दायित्व की सीमा",
      "Security": "सुरक्षा",
      "Privacy": "गोपनीयता",
      "Terms": "शर्तें",
      "Privacy Policy": "गोपनीयता नीति",
      "Terms & Conditions": "नियम और शर्तें",
      "Pick whichever is easiest for you.": "जो आपको सबसे आसान लगे, वही चुनें।",
      "Back to the course": "कोर्स पर वापस जाएँ",
      "See the education record": "शिक्षा का रिकॉर्ड देखें",
      "LEARNING LOG": "सीखने का ब्यौरा",
      "LEARNING": "सीखना",
      "COMING SOON": "जल्द आ रहा है",
      "Coming soon": "जल्द आ रहा है",
      "THE FULL LIST": "पूरी सूची",
      "THE BRIEF": "संक्षेप",
      "THE WORK": "काम",
      "WHAT CAME OUT": "जो निकलकर आया",
      "THE WEB WORK": "वेब का काम",
      "THE SHORT VERSION": "संक्षिप्त रूप",
      "IN SHORT": "संक्षेप में",
      "IN ORDER": "क्रम में",
      "ACADEMIC RECORD": "शैक्षिक रिकॉर्ड",
      "SELECTED WORK": "चुना हुआ काम",
      "BUILT AND WRITTEN": "निर्मित और लिखित",
      "CERTIFICATES": "प्रमाणपत्र",
      "FOR VERIFICATION": "सत्यापन के लिए",
      "LEGAL": "कानूनी",
      "PAGES": "पेज",
      "Page not found": "पेज नहीं मिला",
      "Web development": "वेब डेवलपमेंट",
      "Study": "अध्ययन",
      "Personal": "व्यक्तिगत",
      "Development": "डेवलपमेंट",
      "Front end": "फ्रंटएंड",
      "Front-end development": "फ्रंट-एंड डेवलपमेंट",
      "Back end and performance": "बैकएंड और परफ़ॉर्मेंस",
      "Full stack": "फुल स्टैक",
      "Full-Stack Web Development": "फुल-स्टैक वेब डेवलपमेंट",
      "WordPress Development": "वर्डप्रेस डेवलपमेंट",
      "WordPress Development short course": "वर्डप्रेस डेवलपमेंट शॉर्ट कोर्स",
      "Introduction to Data Analysis": "डेटा विश्लेषण का परिचय",
      "Academic Writing": "शैक्षिक लेखन",
      "Academic writing": "शैक्षिक लेखन",
      "Data analysis": "डेटा विश्लेषण",
      "Spreadsheets": "स्प्रेडशीट",
      "Research and writing": "अनुसंधान और लेखन",
      "Writing and note-taking": "लेखन और नोट्स बनाना",
      "Design and development": "डिज़ाइन और डेवलपमेंट",
      "Web-development skills": "वेब-डेवलपमेंट कौशल",
      "The web-development years": "वेब-डेवलपमेंट के वर्ष",
      "SSC and HSC": "SSC और HSC",
      "Incompleted": "अपूर्ण",
      "Completed, May 2026": "पूर्ण, मई २०२६",
      "Self-directed": "स्व-निर्देशित",
      "Self-directed full-stack study": "स्व-निर्देशित फुल-स्टैक अध्ययन",
      "Side project": "साइड प्रोजेक्ट",
      "Sample content": "नमूना सामग्री",
      "Sample Provider": "नमूना प्रदाता",
      "Sample screenshots from the project.": "प्रोजेक्ट के नमूना स्क्रीनशॉट।",
      "A small experiment.": "एक छोटा प्रयोग।",
      "A short written project.": "एक छोटा लिखित प्रोजेक्ट।",
      "A studio site with booking and a small shop.": "बुकिंग और छोटी दुकान वाली स्टूडियो साइट।",
      "A WooCommerce store on a custom theme.": "कस्टम थीम पर बना WooCommerce स्टोर।",
      "A WordPress agency site built with ACF Pro.": "ACF Pro से बनी वर्डप्रेस एजेंसी साइट।",
      "A static travel site in plain HTML, CSS and JavaScript.": "सादे HTML, CSS और JavaScript से बनी स्टैटिक ट्रैवल साइट।",
      "A six-month short course in WordPress development at Dhaka IT Institute.": "ढाका आईटी इंस्टीट्यूट में वर्डप्रेस डेवलपमेंट का छह महीने का शॉर्ट कोर्स।",
      "Self-directed study of Node.js, PHP back end, MySQL and React.": "Node.js, PHP बैकएंड, MySQL और React का स्व-निर्देशित अध्ययन।",
      "Working with spreadsheets, summaries and first charts.": "स्प्रेडशीट, सारांश और पहले चार्ट के साथ काम।",
      "Planning, drafting and referencing an academic piece.": "शैक्षिक लेख की योजना, मसौदा और संदर्भ।",
      "Microsoft Office Specialist (MOS) Excel — formulas, tables and charts.": "Microsoft Office Specialist (MOS) Excel — फ़ॉर्मूला, तालिकाएँ और चार्ट।",
      "Reading, writing, listening and speaking practice for the IELTS test.": "IELTS परीक्षा के लिए पठन, लेखन, श्रवण और वाक् अभ्यास।",
      "A living log of what I’ve finished and what’s planned next.": "जो पूरा कर चुका हूँ और आगे क्या योजना है — सब यहाँ।",
      "Filter by status or topic, or search by name.": "स्थिति या विषय से फ़िल्टर करें, या नाम से खोजें।",
      "Filter by category; every page covers the brief, the work and the result.": "श्रेणी से फ़िल्टर करें; हर पेज में संक्षेप, काम और परिणाम है।",
      "Filter by issuer and year.": "जारीकर्ता और वर्ष से फ़िल्टर करें।",
      "Everything on the list, completed or not.": "सूची की हर चीज़, पूर्ण हो या न हो।",
      "What’s lined up after the finished courses.": "पूरे कोर्स के बाद क्या कतार में है।",
      "Courses taken so far, with certificates where they exist.": "अब तक लिए गए कोर्स, जहाँ प्रमाणपत्र हैं उनके साथ।",
      "Academic record, newest first.": "शैक्षिक रिकॉर्ड, नया पहले।",
      "Education and work, newest first.": "शिक्षा और काम, नया पहले।",
      "The essentials, at a glance.": "ज़रूरी चीज़ें, एक नज़र में।",
      "The direct ways to reach me.": "मुझ तक पहुँचने के प्रत्यक्ष रास्ते।",
      "Name, email, message — all three required.": "नाम, ईमेल, संदेश — तीनों ज़रूरी।",
      "Open any card for the brief, the work and the result.": "संक्षेप, काम और परिणाम के लिए कोई भी कार्ड खोलें।",
      "No courses match that yet — try another status or topic, or clear the search.": "अभी कोई कोर्स मेल नहीं खाता — दूसरी स्थिति या विषय आज़माएँ, या खोज हटाएँ।",
      "Nothing in this category yet.": "इस श्रेणी में अभी कुछ नहीं।",
      "Nothing in that combination — try another year or issuer.": "इस संयोजन में कुछ नहीं — दूसरा वर्ष या जारीकर्ता आज़माएँ।",
      "That page isn’t here. It may have moved, or I may have renamed it. Nothing to see — but the record lives on.": "वह पेज यहाँ नहीं है। हो सकता है वह हट गया हो, या मैंने नाम बदल दिया हो। देखने को कुछ नहीं — पर रिकॉर्ड बना हुआ है।",
      "Entries marked as samples show style and skill; they are not client deliverables. Course and certificate records are listed for information only.": "नमूना चिह्नित प्रविष्टियाँ शैली और कौशल दिखाती हैं; ये ग्राहक को सौंपा गया काम नहीं हैं। कोर्स और प्रमाणपत्र केवल जानकारी के लिए सूचीबद्ध हैं।",
      "Issuer for every certificate on file.": "फ़ाइल में रखे हर प्रमाणपत्र का जारीकर्ता।",
      "Course certificates and school-leaving certificates, kept here so they can be checked. The images are placeholders until the real files arrive.": "कोर्स प्रमाणपत्र और स्कूल छोड़ने के प्रमाणपत्र, जाँच के लिए यहाँ रखे गए। असली फ़ाइलें आने तक छवियाँ नमूना हैं।",
      "Clear your browser data and they disappear. The site starts over as if nothing happened.": "ब्राउज़र डेटा साफ़ करें और वे ग़ायब हो जाएँगे। साइट ऐसे शुरू होती है जैसे कुछ हुआ ही न हो।",
      "Your browser keeps three small flags for this site. They never leave your device:": "आपका ब्राउज़र इस साइट के लिए तीन छोटे फ़्लैग रखता है। ये कभी आपका डिवाइस नहीं छोड़ते:",
      "You can block third-party fonts or clear this site's data whenever you like. Either way, the site keeps working.": "आप चाहें तो थर्ड-पार्टी फ़ॉन्ट ब्लॉक कर सकते हैं या इस साइट का डेटा हटा सकते हैं। जैसे भी हो, साइट चलती रहती है।",
      "If this policy changes, the page is updated in place with a new date at the top.": "नीति बदले तो पेज यहीं नई तारीख़ के साथ अपडेट होता है।",
      "These terms may be updated in place, with a new date at the top of the page.": "ये शर्तें पेज के शीर्ष पर नई तारीख़ के साथ अपडेट हो सकती हैं।",
      "Last updated 17 December 2026.": "अंतिम अपडेट १७ दिसंबर २०२६।",
      "No cookies, no ads, no analytics. There is nothing to sign up for either. Nothing about you is collected or sold.": "न कुकी, न विज्ञापन, न एनालिटिक्स। किसी चीज़ में साइन-अप भी नहीं। आपके बारे में कुछ भी इकट्ठा या बेचा नहीं जाता।",
      "Pages may link outward, for example to my Fiverr profile. Once you leave this site, the destination's own policy applies.": "पेज बाहरी लिंक दे सकते हैं, जैसे मेरी Fiverr प्रोफ़ाइल। इस साइट से निकलते ही गंतव्य की अपनी नीति लागू होती है।",
      "When you contact me": "जब आप मुझसे संपर्क करें",
      "Third parties that are contacted": "जिनसे संपर्क किया जाता है (तृतीय पक्ष)",
      "Who I am, how I got here, and what I’m learning now.": "मैं कौन हूँ, यहाँ कैसे पहुँचा, और अब क्या सीख रहा हूँ।",
      "I’m early in my career. Most of what’s on this site comes from the last couple of years of work and study.": "करियर के शुरुआती दौर में हूँ। इस साइट का अधिकांश हिस्सा पिछले दो-तीन वर्षों के काम और पढ़ाई से है।",
      "I’m moving in a new direction, and the record of how I got here stays on this site.": "नई दिशा में बढ़ रहा हूँ, और यहाँ तक पहुँचने का ब्यौरा इस साइट पर बना रहता है।",
      "I’m moving in a new direction, and writing down what I learn as I go.": "नई दिशा में बढ़ रहा हूँ, और रास्ते में जो सीखता हूँ उसे लिखता रहता हूँ।",
      "Now I’m studying full-stack development on my own — Node.js, PHP back end, MySQL, React — and writing down what I learn as I go.": "अब स्वयं फुल-स्टैक डेवलपमेंट पढ़ रहा हूँ — Node.js, PHP बैकएंड, MySQL, React — और रास्ते में जो सीखता हूँ वह लिखता रहता हूँ।",
      "Things I’ve built and written, sorted into three categories: web development, study and personal. The entries below are samples for now; real ones replace them as I write them up.": "जो बनाया और लिखा, तीन श्रेणियों में: वेब डेवलपमेंट, अध्ययन और व्यक्तिगत। नीचे की प्रविष्टियाँ अभी नमूना हैं; लेखन पूरा होते ही असली इनकी जगह लेंगे।",
      "I’m Sheikh Sadman, a web developer from Dhaka, Bangladesh.": "मैं शेख सदमान, ढाका, बांग्लादेश से एक वेब डेवलपर।",
      "I’m Sheikh Sadman, a web developer from Dhaka, Bangladesh. Since 2025 I’ve built WordPress sites for clients on Fiverr, Upwork and direct clients: Elementor pages, WooCommerce shops, and speed work on sites that had grown heavy.": "मैं शेख सदमान, ढाका, बांग्लादेश से एक वेब डेवलपर। २०२५ से Fiverr, Upwork और प्रत्यक्त ग्राहकों के लिए वर्डप्रेस साइटें बना रहा हूँ: Elementor पेज, WooCommerce दुकानें, और भारी हो चुकी साइटों की स्पीड का काम।",
      "I built WordPress and front-end sites for clients on Fiverr and Upwork, and for people who found me directly. Now I’m studying full-stack development, and this site records what I’ve done and what I’ve learned.": "Fiverr और Upwork के ग्राहकों तथा जो मुझे सीधे मिले उनके लिए वर्डप्रेस और फ्रंट-एंड साइटें बनाईं। अब फुल-स्टैक डेवलपमेंट पढ़ रहा हूँ, और यह साइट बताती है कि मैंने क्या किया और क्या सीखा।",
      "Most of my paid work has been WordPress — Elementor, WooCommerce, speed fixes — for clients on Fiverr and Upwork, plus direct clients.": "मेरे अधिकांश पेड काम वर्डप्रेस रहे — Elementor, WooCommerce, स्पीड फ़िक्स — Fiverr और Upwork के ग्राहकों के लिए, साथ में प्रत्यक्त ग्राहक।",
      "Bengali (native), English (fluent), Spanish (basic)": "बांग्ला (मातृभाषा), अंग्रेज़ी (धाराप्रवाह), स्पैनिश (सामान्य)",
      "Dhaka, Bangladesh": "ढाका, बांग्लादेश",
      "Dhaka, Bangladesh · Bengali (native), English (fluent), Spanish (basic)": "ढाका, बांग्लादेश · बांग्ला (मातृभाषा), अंग्रेज़ी (धाराप्रवाह), स्पैनिश (सामान्य)",
      "Freelance WordPress and web developer": "फ्रीलांस वर्डप्रेस और वेब डेवलपर",
      "Freelance WordPress and front-end development since 2025": "२०२५ से फ्रीलांस वर्डप्रेस और फ्रंट-एंड डेवलपमेंट",
      "Freelance client work, mostly WordPress.": "फ्रीलांस ग्राहकों का काम, ज़्यादातर वर्डप्रेस।",
      "Fiverr, Upwork, direct clients": "Fiverr, Upwork, प्रत्यक्त ग्राहक",
      "Web developer from Dhaka, Bangladesh — WordPress and front-end work, now studying full-stack development.": "ढाका, बांग्लादेश से वेब डेवलपर — वर्डप्रेस और फ्रंट-एंड का काम, अब फुल-स्टैक डेवलपमेंट पढ़ रहा हूँ।",
      "Web developer in Dhaka, Bangladesh.": "ढाका, बांग्लादेश में वेब डेवलपर।",
      "Dhaka IT Institute · 6 months · Completed June 2025": "Dhaka IT Institute · ६ महीने · जून २०२५ में पूर्ण",
      "Dhaka IT Institute · 6 months · June 2025": "Dhaka IT Institute · ६ महीने · जून २०२५",
      "Dhaka IT Institute, 6 months": "Dhaka IT Institute, ६ महीने",
      "Self-directed · 2025 onward": "स्व-निर्देशित · २०२५ से",
      "2025 onward": "२०२५ से",
      "June 2025": "जून २०२५",
      "March 2025": "मार्च २०२५",
      "November 2024": "नवंबर २०२४",
      "Sample Provider · Completed March 2025": "नमूना प्रदाता · मार्च २०२५ में पूर्ण",
      "Sample Provider · Completed November 2024": "नमूना प्रदाता · नवंबर २०२४ में पूर्ण",
      "Sample Provider · Planned for 2027": "नमूना प्रदाता · २०२७ के लिए योजना",
      "SSC at Government Rupnagar Model School and College (completed); HSC at Ahsania Mission College, Dhaka (incompleted)": "SSC — Government Rupnagar Model School and College (पूर्ण); HSC — Ahsania Mission College, ढाका (अपूर्ण)",
      "Credential ID: SAMPLE-0001": "क्रेडेंशियल आईडी: SAMPLE-0001",
      "Credential ID: SAMPLE-0002": "क्रेडेंशियल आईडी: SAMPLE-0002",
      "Credential ID: SAMPLE-0003": "क्रेडेंशियल आईडी: SAMPLE-0003",
      "Credential ID: SAMPLE-0004": "क्रेडेंशियल आईडी: SAMPLE-0004",
      "Certificate or transcript — HSC (placeholder)": "प्रमाणपत्र या ट्रांसक्रिप्ट — HSC (प्लेसहोल्डर)",
      "Certificate or transcript — SSC (placeholder)": "प्रमाणपत्र या ट्रांसक्रिप्ट — SSC (प्लेसहोल्डर)",
      "HTML and CSS, JavaScript": "HTML और CSS, JavaScript",
      "PHP, speed optimisation": "PHP, स्पीड ऑप्टिमाइज़ेशन",
      "WooCommerce, custom theme": "WooCommerce, कस्टम थीम",
      "Built flexible page layouts the office staff can reorder.": "लचीले पेज लेआउट बनाएँ जिन्हें ऑफ़िस स्टाफ़ दोबारा क्रमबद्ध कर सकता है।",
      "Built formulas from SUM up to lookups.": "SUM से लुकअप तक के फ़ॉर्मूला बनाएँ।",
      "Built summary tables and a first chart.": "सारांश तालिकाएँ और पहला चार्ट बनाया।",
      "Built the main pages in Elementor Pro — home, treatments, about, contact.": "Elementor Pro में मुख्य पेज बनाए — होम, उपचार, परिचय, संपर्क।",
      "Built the smallest version that could prove or disprove it.": "साबित या खंडन करने वाला सबसे छोटा संस्करण बनाया।",
      "Checked keyboard navigation and screen-reader basics before handover.": "हस्तांतरण से पहले कीबोर्ड नेविगेशन और स्क्रीन-रीडर की बुनियादी जाँच की।",
      "Cleaned a small spreadsheet until it made sense.": "जब तक समझ न आए, छोटी स्प्रेडशीट साफ़ की।",
      "Compressed the images and checked the load time.": "छवियाँ संपीड़ित कीं और लोड समय जाँचा।",
      "Designed product and category pages to fit the shop’s look.": "दुकान के रूप के अनुरूप उत्पाद और श्रेणी पेज डिज़ाइन किए।",
      "Drafted, cut and reordered until the argument held.": "तर्क टिकने तक मसौदा लिखा, काटा और फिर से क्रमबद्ध किया।",
      "Formatted tables so they stay readable.": "तालिकाएँ ऐसा स्वरूप दिया कि पढ़ने योग्य रहें।",
      "Added the gallery and form validation in plain JavaScript.": "सादे JavaScript में गैलरी और फ़ॉर्म वैलिडेशन जोड़ा।",
      "Kept the theme small so WordPress updates stay simple.": "थीम छोटी रखी ताकि वर्डप्रेस अपडेट सरल रहें।",
      "Kept what worked and deleted the rest.": "जो चलता था रखा, बाकी हटा दिया।",
      "Made a chart that updates with the data.": "डेटा के साथ अपडेट होने वाला चार्ट बनाया।",
      "Narrowed a broad topic into one question worth answering.": "व्यापक विषय को एक ऐसे प्रश्न में सीमित किया जिसका उत्तर देना बनता हो।",
      "New case studies go up without a developer: fill in the fields, publish, done.": "डेवलपर के बिना नए केस स्टडी अपलोड होते हैं: ख़ाने भरें, प्रकाशित करें, बस।",
      "Practised speaking questions out loud.": "बोलने वाले प्रश्नों को ज़ोर से अभ्यास किया।",
      "Ran the checkout on a phone before calling it finished.": "पूरा कहने से पहले फ़ोन पर चेकआउट चलाया।",
      "Referenced sources in one consistent style.": "स्रोतों का हवाला एकसमान शैली में दिया।",
      "Registered custom fields for case studies, services and team members.": "केस स्टडी, सेवाओं और टीम सदस्यों के लिए कस्टम फ़ील्ड दर्ज किए।",
      "Rewrote the sections that didn’t hold.": "जो हिस्से नहीं टिके, उन्हें फिर से लिखा।",
      "Set up WordPress with a child theme so future updates don’t wipe the custom work.": "कस्टम काम अपडेट में न मिटे इसलिए चाइल्ड थीम के साथ वर्डप्रेस सेटअप किया।",
      "Set up shipping, tax and payment pages.": "शिपिंग, कर और भुगतान पेज सेटअप किए।",
      "Sketched the idea in a page of notes.": "एक पेज नोट्स में विचार की रूपरेखा बनाई।",
      "Styled them with one stylesheet and a few breakpoints.": "एक स्टाइलशीट और कुछ ब्रेकपॉइंट से स्टाइल दिया।",
      "Timed practice for the reading and listening sections.": "पठन और श्रवण खंडों का समयबद्ध अभ्यास।",
      "Took notes from a few sources and kept the citations straight.": "कुछ स्रोतों से नोट्स लिए और उद्धरण सही रखे।",
      "Turned a broad topic into a clear argument.": "व्यापक विषय को स्पष्ट तर्क में बदला।",
      "Went through every page on a phone and fixed what broke.": "फ़ोन पर हर पेज देखा और जो टूटा उसे ठीक किया।",
      "Wired up WooCommerce for products, cart and checkout.": "उत्पाद, कार्ट और चेकआउट के लिए WooCommerce जोड़ा।",
      "Wrote Task 1 and Task 2 answers to a plan.": "योजना के अनुसार Task 1 और Task 2 के उत्तर लिखे।",
      "Wrote a small custom theme around WooCommerce.": "WooCommerce के इर्द-गिर्द छोटी कस्टम थीम लिखी।",
      "Wrote down what the numbers showed.": "आँकड़े जो दिखा रहे थे, वह लिख डाला।",
      "Wrote the pages as semantic HTML.": "पेज सिमेंटिक HTML के रूप में लिखे।",
      "A marketing site with no database behind it: destination pages, a gallery, an enquiry form. This sample describes the static version — quick to load, cheap to host, easy to hand over.": "बिना डेटाबेस वाली मार्केटिंग साइट: गंतव्य पेज, गैलरी और पूछताछ फ़ॉर्म। यह नमूना स्टैटिक संस्करण का वर्णन है — तेज़ी से लोड होता है, होस्टिंग सस्ती, सौंपना आसान।",
      "A store the owner can run day to day: add products, adjust stock and answer orders from the WooCommerce dashboard.": "मालिक रोज़ चला सकने वाला स्टोर: उत्पाद जोड़ें, स्टॉक समायोजित करें और WooCommerce डैशबोर्ड से ऑर्डर का जवाब दें।",
      "A throwaway build made to test one idea before deciding whether it was worth anything. The sample text here describes the usual shape of such an experiment.": "एक विचार को आज़माने के लिए बनाया गया अस्थायी निर्माण, ताकि पता चले कि उसमें कुछ दम है या नहीं। यहाँ का नमूना टेक्स्ट ऐसे प्रयोग की सामान्य बनावट बताता है।",
      "A wellness studio needs one place for visitors to read about treatments, book a time and buy a few products. This sample page describes a build like that: WordPress underneath, Elementor Pro for the pages, WooCommerce for the shop.": "वेलनेस स्टूडियो को आगंतुकों के लिए उपचार पढ़ने, समय बुक करने और कुछ उत्पाद ख़रीदने के लिए एक जगह चाहिए। यह नमूना पेज ऐसा ही निर्माण बताता है: नीचे वर्डप्रेस, पेजों के लिए Elementor Pro, दुकान के लिए WooCommerce।",
      "A written piece on a topic I was studying: a question, a handful of sources, an argument, a conclusion. It exists to practise structure — this sample page stands in for the real one.": "जिस विषय को पढ़ रहा था उस पर लिखित टुकड़ा: एक प्रश्न, कुछ स्रोत, एक तर्क, एक निष्कर्ष। यह संरचना का अभ्यास करने के लिए है — यह नमूना पेज असली की जगह लेता है।",
      "An agency site where case studies, team members and services repeat in different orders. This sample describes a build that uses Advanced Custom Fields so that content stays editable without touching the theme.": "एजेंसी साइट जहाँ केस स्टडी, टीम सदस्य और सेवाएँ अलग क्रम में दोहराई जाती हैं। यह नमूना Advanced Custom Fields वाले निर्माण का वर्णन है, जिसमें थीम छुए बिना सामग्री संपादन-योग्य रहती है।",
      "An online boutique needs product pages that load quickly and a checkout that doesn’t get in the way. This sample describes a store built on a custom theme rather than a page builder — fewer plugins, tighter control.": "ऑनलाइन बुटीक को तेज़ी से लोड होने वाले उत्पाद पेज और बाधा न डालने वाला चेकआउट चाहिए। यह नमूना पेज बिल्डर के बजाय कस्टम थीम पर बने स्टोर का वर्णन है — कम प्लगइन, कड़ा नियंत्रण।",
      "An answer — keep going, or stop. Either way, a day spent learning by making.": "एक उत्तर — आगे बढ़ें, या रुकें। जैसे भी हो, बनाकर सीखने में बीता एक दिन।",
      "A finished write-up, and a clearer idea of how long research actually takes.": "एक पूरा लेख, और अनुसंधान में वास्तव में कितना समय लगता है इसकी स्पष्ट समझ।",
      "The site is provided “as is”. It is kept accurate and available in good faith, but neither is guaranteed. Nothing here is professional advice or a binding offer. Projects are agreed separately, wherever they happen.": "साइट “जैसी है वैसी ही” उपलब्ध कराई जाती है। इसे भरोसेमंद ढंग से सही और चालु रखने की कोशिश की जाती है, पर कोई गारंटी नहीं। यहाँ कुछ भी पेशेवर सलाह या बाध्यकारी प्रस्ताव नहीं है। प्रोजेक्ट अलग से तय होते हैं, जहाँ भी हों।",
      "The site links out to services like Fiverr, WhatsApp, Telegram, LinkedIn and GitHub for convenience. Their own terms apply to anything you do there. Work arranged through the linked Fiverr profile, for example, falls under Fiverr's terms.": "सुविधा के लिए साइट Fiverr, WhatsApp, Telegram, LinkedIn और GitHub जैसी सेवाओं पर बाहरी लिंक देती है। वहाँ आप जो भी करें उस पर उनकी अपनी शर्तें लागू होती हैं। जैसे, लिंक की गई Fiverr प्रोफ़ाइल के माध्यम से तय काम Fiverr की शर्तों के अंतर्गत आता है।",
      "This is Sheikh Sadman's personal portfolio. You're welcome to browse, read, and share links to it. By using the site you agree to these terms.": "यह शेख सदमान का व्यक्तिगत पोर्टफ़ोलियो है। आप इसे देखें, पढ़ें और लिंक शेयर करें — स्वागत है। साइट का उपयोग करके आप इन शर्तों से सहमत होते हैं।",
      "To the fullest extent permitted by law, use of this site and of any site linked from it is at your own risk.": "क़ानून की अनुमति की पूरी सीमा तक, इस साइट और इससे लिंक किसी भी साइट का उपयोग आपके अपने जोखिम पर है।",
      "The studio can change text, prices and opening hours without calling a developer. Bookings and orders arrive in WordPress, where the staff already work.": "स्टूडियो डेवलपर को बुलाए बिना टेक्स्ट, दाम और खुलने का समय बदल सकता है। बुकिंग और ऑर्डर वर्डप्रेस में आते हैं, जहाँ स्टाफ़ पहले से काम करता है।",
      "Static files host anywhere, cost almost nothing to run and don’t need patching. The form sends enquiries to an inbox the owner already checks.": "स्टैटिक फ़ाइलें कहीं भी होस्ट होती हैं, चलाने का ख़र्च लगभग शून्य, और पैचिंग की ज़रूरत नहीं। फ़ॉर्म पूछताछ उस इनबॉक्स में भेजता है जो मालिक पहले से देखता है।",
      "ss-scroll-progress: remembers the reading-progress bar position.": "<code>ss-scroll-progress</code>: पढ़ने-प्रगति बार की स्थिति याद रखता है।",
      "ss-reduced-motion: remembers your reduced-motion preference for the site.": "<code>ss-reduced-motion</code>: साइट के लिए आपकी reduced-motion प्राथमिकता याद रखता है।",
      "ss-intro: makes the short intro animation play once per browser tab.": "<code>ss-intro</code>: छोटा इंट्रो एनिमेशन ब्राउज़र टैब में एक ही बार चलाता है।",
      "Only two outside services hear from a page load. Google Fonts (fonts.googleapis.com, fonts.gstatic.com) serves the type you are reading, which sends your IP to Google — their privacy policy covers that. Vercel hosts the site and keeps ordinary server logs, covered by Vercel's policy.": "पेज लोड होने पर केवल दो बाहरी सेवाएँ जानती हैं। <strong>Google Fonts</strong> (fonts.googleapis.com, fonts.gstatic.com) आपके पढ़े जा रहे फ़ॉन्ट भेजता है, जिससे आपका IP Google को जाता है — इस पर उनकी <a href=\"https://policies.google.com/privacy\" rel=\"noopener\">गोपनीयता नीति</a> लागू होती है। <strong>Vercel</strong> साइट होस्ट करता है और सामान्य सर्वर लॉग रखता है, जो <a href=\"https://vercel.com/legal/privacy-policy\" rel=\"noopener\">Vercel की नीति</a> के अंतर्गत आते हैं।",
      "The channels on the contact page (WhatsApp, Telegram, email, LinkedIn, GitHub) are run by those companies. Anything you send goes through their own privacy policies. I only ever see what you choose to send.": "<a href=\"/contact\">संपर्क पेज</a> के चैनल (WhatsApp, Telegram, ईमेल, LinkedIn, GitHub) उन कंपनियों द्वारा चलाए जाते हैं। आप जो भी भेजें उस पर उनकी अपनी गोपनीयता नीतियाँ लागू होती हैं। मुझे केवल वही दिखता है जो आप भेजना चुनते हैं।",
      "The site is served over HTTPS and ships a strict Content-Security-Policy: scripts run only from this origin or an exact hash, never inline. It also sends clickjacking, MIME-sniffing and permissions headers, plus HSTS. No accounts, no cookies, no third-party scripts. The message form posts to Web3Forms, which forwards your name, email and message to me; it carries a honeypot against bots. Found a problem? Report it through the contact page or the repository's security policy.": "साइट HTTPS पर चलती है और सख़्त Content-Security-Policy भेजती है: स्क्रिप्ट केवल इसी उत्पत्ति या सटीक हैश से चलती हैं, कभी इनलाइन नहीं। साथ में क्लिकजैकिंग, MIME-sniffing और permissions हेडर, तथा HSTS भी जाते हैं। कोई खाता नहीं, कोई कुकी नहीं, कोई थर्ड-पार्टी स्क्रिप्ट नहीं। संदेश फ़ॉर्म Web3Forms पर जाता है, जो आपका नाम, ईमेल और संदेश मुझ तक पहुँचाता है; इसमें बॉट के ख़िलाफ़ हनीपॉट है। कोई समस्या मिली? <a href=\"/contact\">संपर्क पेज</a> या रिपॉज़िटरी की <a href=\"https://github.com/MR-SHEIKH123/Sheikh-Sadman/security/policy\" target=\"_blank\" rel=\"noopener noreferrer\">सुरक्षा नीति</a> से बताएँ।",
      "Ask through the contact page.": "<a href=\"/contact\">संपर्क पेज</a> से पूछें।",
      "Questions, corrections, or a project in mind? Get in touch.": "प्रश्न, सुधार, या मन में कोई प्रोजेक्ट? <a href=\"/contact\">संपर्क करें</a>।",
      "Prefer email? Write to hello@sadman.dev directly.": "ईमेल पसंद है? सीधे <a href=\"mailto:hello@sadman.dev\">hello@sadman.dev</a> पर लिखें।",
      "The web work so far: many web projects completed over the years, and a good rating earned on Fiverr and Upwork — both platforms I’ve since moved on from. Most of it was WordPress; some of it was plain HTML, CSS and JavaScript when a page builder would have been overkill.": "अब तक का वेब काम: सालों में कई वेब प्रोजेक्ट पूरे, और <a href=\"https://www.fiverr.com/sheikhsadman451/\" target=\"_blank\" rel=\"noopener noreferrer\">Fiverr</a> तथा Upwork पर अच्छी रेटिंग — दोनों प्लेटफ़ॉर्म से अब मैं आगे बढ़ चुका हूँ। अधिकांश वर्डप्रेस था; कुछ सादे HTML, CSS और JavaScript में, जहाँ पेज बिल्डर ज़्यादती हो जाता।",
      "Most of the project work so far has been web development — many projects completed over the years, with a good rating earned on Fiverr and Upwork. I’ve since moved on from both platforms.": "अब तक का अधिकांश प्रोजेक्ट काम वेब डेवलपमेंट रहा — सालों में कई प्रोजेक्ट पूरे, और <a href=\"https://www.fiverr.com/sheikhsadman451/\" target=\"_blank\" rel=\"noopener noreferrer\">Fiverr</a> तथा Upwork पर अच्छी रेटिंग। दोनों प्लेटफ़ॉर्म से अब आगे बढ़ चुका हूँ।",
      "Unless a page says otherwise, the writing, design and code are © 2026 Sheikh Sadman. Third-party assets (icons, fonts, imagery) are open-licensed and credited in the repository's assets/README.md.": "जब तक पेज कुछ और न कहे, लेखन, डिज़ाइन और कोड © २०२६ शेख सदमान है। तृतीय पक्ष की संपत्तियाँ (आइकन, फ़ॉन्ट, छवियाँ) ओपन-लाइसेंस्ड हैं और रिपॉज़िटरी की <code>assets/README.md</code> में श्रेय दर्ज है।",
      "Many": "कई",
      "Good": "अच्छी",
      "Projects completed": "प्रोजेक्ट पूर्ण",
      "Fiverr & Upwork rating (moved on)": "Fiverr और Upwork रेटिंग (आगे बढ़ चुका)",
      "HSC — Ahsania Mission College, Dhaka (incompleted)": "<b>HSC</b> — Ahsania Mission College, ढाका (अपूर्ण)",
      "SSC — Government Rupnagar Model School and College, Dhaka": "<b>SSC</b> — Government Rupnagar Model School and College, ढाका",
      "WordPress Development — Dhaka IT Institute, 6 months · Completed June 2025": "<b>वर्डप्रेस डेवलपमेंट</b> — Dhaka IT Institute, ६ महीने · जून २०२५ में पूर्ण",
      "Full-Stack Web Development — Self-directed, 2025 onward · Completed": "<b>फुल-स्टैक वेब डेवलपमेंट</b> — स्व-निर्देशित, २०२५ से · पूर्ण",
      "Introduction to Data Analysis — Sample Provider · Completed March 2025": "<b>डेटा विश्लेषण का परिचय</b> — नमूना प्रदाता · मार्च २०२५ में पूर्ण",
      "Academic Writing — Sample Provider · Completed November 2024": "<b>शैक्षिक लेखन</b> — नमूना प्रदाता · नवंबर २०२४ में पूर्ण",
      "MOS Excel — Sample Provider · Planned": "<b>MOS Excel</b> — नमूना प्रदाता · योजना",
      "IELTS — Sample Provider · Planned": "<b>IELTS</b> — नमूना प्रदाता · योजना",
      "WordPress Development — Dhaka IT Institute · June 2025": "<b>वर्डप्रेस डेवलपमेंट</b> — Dhaka IT Institute · जून २०२५",
      "Full-Stack Web Development — Self-directed": "<b>फुल-स्टैक वेब डेवलपमेंट</b> — स्व-निर्देशित",
      "Introduction to Data Analysis — Sample Provider · March 2025 · SAMPLE-0001": "<b>डेटा विश्लेषण का परिचय</b> — नमूना प्रदाता · मार्च २०२५ · SAMPLE-0001",
      "Academic Writing — Sample Provider · November 2024 · SAMPLE-0002": "<b>शैक्षिक लेखन</b> — नमूना प्रदाता · नवंबर २०२४ · SAMPLE-0002",
      "MOS Excel — Sample Provider · SAMPLE-0003": "<b>MOS Excel</b> — नमूना प्रदाता · SAMPLE-0003",
      "IELTS — Sample Provider · SAMPLE-0004": "<b>IELTS</b> — नमूना प्रदाता · SAMPLE-0004",
      "Bloom Wellness Studio · Web development · A studio site with booking and a small shop.": "<b>Bloom Wellness Studio</b> · वेब डेवलपमेंट · बुकिंग और छोटी दुकान वाली स्टूडियो साइट।",
      "Sample Research Write-up · Study · A short written project.": "<b>Sample Research Write-up</b> · अध्ययन · एक छोटा लिखित प्रोजेक्ट।",
      "Sample Side Project · Personal · A small experiment.": "<b>Sample Side Project</b> · व्यक्तिगत · एक छोटा प्रयोग।",
      "Return home →": "होम पर वापस जाएँ <span aria-hidden=\"true\">→</span>",
      "Direct message →": "सीधा संदेश <span aria-hidden=\"true\">→</span>",
      "All projects →": "सभी प्रोजेक्ट <span aria-hidden=\"true\">→</span>",
      "All education →": "सभी शिक्षा <span aria-hidden=\"true\">→</span>",
      "All courses →": "सभी कोर्स <span aria-hidden=\"true\">→</span>",
      "See all certificates →": "सभी प्रमाणपत्र देखें <span aria-hidden=\"true\">→</span>",
      "More about me →": "मेरे बारे में और <span aria-hidden=\"true\">→</span>",
      "Next: Apex Consulting Agency →": "आगे: Apex Consulting Agency →",
      "Next: Sample Research Write-up →": "आगे: Sample Research Write-up →",
      "Next: Sample Side Project →": "आगे: Sample Side Project →",
      "Next: TravelCo Website →": "आगे: TravelCo Website →",
      "Next: Urban Boutique Store →": "आगे: Urban Boutique Store →",
      "← Previous: Apex Consulting Agency": "← पिछला: Apex Consulting Agency",
      "← Previous: Bloom Wellness Studio": "← पिछला: Bloom Wellness Studio",
      "← Previous: Sample Research Write-up": "← पिछला: Sample Research Write-up",
      "← Previous: TravelCo Website": "← पिछला: TravelCo Website",
      "← Previous: Urban Boutique Store": "← पिछला: Urban Boutique Store",
      "What stays in your browser": "आपके ब्राउज़र में क्या रहता है",
      "Worked through Node.js, PHP back end, MySQL and React in my own time.": "अपने समय पर Node.js, PHP बैकएंड, MySQL और React पढ़ा।",
      "Completed": "पूर्ण",
      "What I did": "मैंने क्या किया",
      "Institution": "संस्थान",
      "contact page": "संपर्क पेज",
      "privacy policy": "गोपनीयता नीति",
      "security policy": "सुरक्षा नीति",
      "Vercel's policy": "Vercel की नीति",
      "What the build produced.": "निर्माण ने क्या दिया।",
      "The tools used and the work done.": "उपयोग किए गए उपकरण और किया गया काम।",
      "What the project needed, in one paragraph.": "एक पैराग्राफ़ में प्रोजेक्ट को क्या चाहिए था।",
    }
    /* ar, es, pt, fr, id, ru land here as they are authored */
  };

  /* ---------- runtime -------------------------------------------------- */
  var current = "en";
  var started = false;
  var enText = new Map();
  var enHTML = new Map();
  var enAttr = new Map();
  var SKIP = { SVG: 1, SCRIPT: 1, STYLE: 1, OPTION: 1, SELECT: 1, INPUT: 1, TEXTAREA: 1 };

  function norm(s) {
    return String(s).replace(/\s+/g, " ").trim();
  }

  /* JS-built strings (form messages, status summary) resolve through this. */
  function t(key) {
    var d = DICT[current];
    var v = d ? d[norm(key)] : undefined;
    return typeof v === "string" && v.indexOf("<") === -1 ? v : key;
  }
  window.SS_T = t;

  function roots() {
    return document.querySelectorAll("main, .site-header, .site-footer");
  }

  function snap(el) {
    enText.set(el, norm(el.textContent));
    enHTML.set(el, el.innerHTML);
    var attrs = {};
    ["placeholder", "aria-label", "data-roles"].forEach(function (name) {
      if (el.hasAttribute(name)) attrs[name] = el.getAttribute(name);
    });
    if (Object.keys(attrs).length) enAttr.set(el, attrs);
    var kids = el.children;
    for (var i = 0; i < kids.length; i++) {
      if (!SKIP[kids[i].tagName]) snap(kids[i]);
    }
  }

  function translate(el, d) {
    var key = enText.get(el);
    var val = key ? d[key] : undefined;
    if (typeof val === "string") {
      if (val.indexOf("<") !== -1) {
        el.innerHTML = val; /* author promised to mirror the structure */
        return;
      }
      if (el.children.length === 0) {
        el.textContent = val;
        return;
      }
      /* element kids present: only swap if they contribute no text
         (tag-dots, icon spans) — keeps the kids, replaces the words */
      var own = "";
      for (var n = el.firstChild; n; n = n.nextSibling) {
        if (n.nodeType === 3) own += n.nodeValue;
      }
      if (norm(own) === key) {
        var first = null;
        for (n = el.firstChild; n; n = n.nextSibling) {
          if (n.nodeType === 3) {
            if (!first) first = n;
            else n.nodeValue = "";
          }
        }
        if (first) first.nodeValue = val;
        return;
      }
    }
    var ch = el.children;
    for (var i = 0; i < ch.length; i++) {
      if (!SKIP[ch[i].tagName]) translate(ch[i], d);
    }
  }

  function restore(el) {
    var orig = enHTML.get(el);
    if (orig !== undefined && el.innerHTML !== orig) {
      el.innerHTML = orig; /* subtree fully back to English */
      return;
    }
    var ch = el.children;
    for (var i = 0; i < ch.length; i++) {
      if (!SKIP[ch[i].tagName]) restore(ch[i]);
    }
  }

  function applyAttrs(d) {
    enAttr.forEach(function (attrs, el) {
      Object.keys(attrs).forEach(function (name) {
        var orig = attrs[name];
        if (!d) {
          el.setAttribute(name, orig);
          return;
        }
        if (name === "data-roles") {
          el.setAttribute(
            name,
            orig
              .split(",")
              .map(function (word) { return t(word.trim()); })
              .join(",")
          );
          return;
        }
        var v = d[norm(orig)];
        el.setAttribute(name, typeof v === "string" && v.indexOf("<") === -1 ? v : orig);
      });
    });
  }

  function apply(lang) {
    current = lang && (lang === "en" || DICT[lang]) ? lang : "en";
    document.documentElement.lang = current;
    document.documentElement.dir = RTL[current] ? "rtl" : "ltr";
    if (current !== "en" || started) {
      var d = DICT[current];
      Array.prototype.forEach.call(roots(), function (root) {
        if (current === "en") restore(root);
        else translate(root, d);
      });
      applyAttrs(current === "en" ? null : d);
    }
    if (current === "en") {
      document.documentElement.style.removeProperty("--i18n-sample");
    } else {
      document.documentElement.style.setProperty("--i18n-sample", '"' + t("Sample") + '"');
    }
    syncSwitcher();
    started = true;
  }

  function syncSwitcher() {
    if (!langBtn) return;
    var flag = langBtn.querySelector("[data-lang-flag]");
    var name = langBtn.querySelector("[data-lang-name]");
    if (flag) flag.setAttribute("src", "/assets/flags/" + current + ".svg");
    if (name) name.textContent = LANG_NAME[current] || current;
    if (!langMenu) return;
    Array.prototype.forEach.call(langMenu.querySelectorAll("[data-lang]"), function (opt) {
      var code = opt.getAttribute("data-lang");
      var enabled = code === "en" || !!DICT[code];
      opt.setAttribute("aria-disabled", enabled ? "false" : "true");
      opt.setAttribute("aria-selected", code === current ? "true" : "false");
    });
  }

  function setLanguage(lang) {
    apply(lang);
    try {
      localStorage.setItem("ss-lang", current);
    } catch (e) { /* private mode: choice just won't persist */ }
    document.dispatchEvent(new CustomEvent("ss:langchange"));
  }

  /* ---------- init ----------------------------------------------------- */
  function init() {
    Array.prototype.forEach.call(roots(), snap);

    langBtn = document.querySelector("[data-lang-btn]");
    langMenu = document.querySelector("[data-lang-menu]");
    if (langBtn && langMenu) {
      function openMenu() {
        langMenu.hidden = false;
        langBtn.setAttribute("aria-expanded", "true");
        var target =
          langMenu.querySelector('[aria-selected="true"]') || langMenu.firstElementChild;
        if (target) target.focus();
      }
      function closeMenu(refocus) {
        langMenu.hidden = true;
        langBtn.setAttribute("aria-expanded", "false");
        if (refocus) langBtn.focus();
      }
      langBtn.addEventListener("click", function () {
        if (langMenu.hidden) openMenu();
        else closeMenu(false);
      });
      langMenu.addEventListener("click", function (e) {
        var opt = e.target.closest ? e.target.closest("[data-lang]") : null;
        if (!opt || opt.getAttribute("aria-disabled") === "true") return;
        setLanguage(opt.getAttribute("data-lang"));
        closeMenu(true);
      });
      langMenu.addEventListener("keydown", function (e) {
        var opts = Array.prototype.slice.call(
          langMenu.querySelectorAll('[data-lang]:not([aria-disabled="true"])')
        );
        var i = opts.indexOf(document.activeElement);
        if (e.key === "ArrowDown") {
          e.preventDefault();
          opts[Math.min(i + 1, opts.length - 1)].focus();
        } else if (e.key === "ArrowUp") {
          e.preventDefault();
          opts[Math.max(i - 1, 0)].focus();
        } else if (e.key === "Home") {
          e.preventDefault();
          if (opts[0]) opts[0].focus();
        } else if (e.key === "End") {
          e.preventDefault();
          if (opts[opts.length - 1]) opts[opts.length - 1].focus();
        } else if (e.key === "Escape") {
          e.preventDefault();
          closeMenu(true);
        } else if (e.key === "Tab") {
          closeMenu(false);
        } else if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          var el = document.activeElement;
          if (el && el.getAttribute("aria-disabled") !== "true") {
            setLanguage(el.getAttribute("data-lang"));
            closeMenu(true);
          }
        }
      });
      document.addEventListener("click", function (e) {
        if (langMenu.hidden) return;
        if (!langMenu.contains(e.target) && !langBtn.contains(e.target)) closeMenu(false);
      });
      document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && !langMenu.hidden) closeMenu(true);
      });
    }

    var saved = null;
    try {
      saved = localStorage.getItem("ss-lang");
    } catch (e) { /* ignore */ }
    if (saved && saved !== "en" && DICT[saved]) apply(saved);

    var sw = document.querySelector("[data-lang-switch]");
    if (sw) sw.hidden = false; /* JS is here — the switcher can work */
  }

  init();
})();
