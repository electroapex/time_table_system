const ACADEMIC_MANAGEMENT_DATA = [
  {
    title: "Main",
    items: [
      {
        label: "Dashboard",
        href: "#",
        icon: "layout-dashboard",
        active: false,
      },
    ],
  },
  {
    title: "Academic Management",
    items: [
      {
        label: "Teachers",
        href: "#",
        icon: "graduation-cap",
        active: false,
      },
      {
        label: "Students",
        href: "#",
        icon: "users",
        active: false,
      },
      {
        label: "Courses",
        href: "#",
        icon: "book-open",
        active: true,
      },
      {
        label: "Subjects",
        href: "#",
        icon: "library",
        active: false,
      },
      {
        label: "Departments",
        href: "#",
        icon: "building-2",
        active: false,
      },
      {
        label: "Classes",
        href: "#",
        icon: "school",
        active: false,
      },
    ],
  },
  {
    title: "Infrastructure",
    items: [
      {
        label: "Buildings",
        href: "#",
        icon: "building",
        active: false,
      },
      {
        label: "Rooms",
        href: "#",
        icon: "door-open",
        active: false,
      },
    ],
  },
  {
    title: "Scheduling",
    items: [
      {
        label: "Timetable Builder",
        href: "#",
        icon: "calendar-plus",
        active: false,
      },
      {
        label: "Timetable Viewer",
        href: "#",
        icon: "calendar-days",
        active: false,
      },
      {
        label: "Time Slots",
        href: "#",
        icon: "clock",
        active: false,
      },
      {
        label: "Holidays",
        href: "#",
        icon: "calendar-heart",
        active: false,
      },
      {
        label: "Semesters",
        href: "#",
        icon: "calendar-range",
        active: false,
      },
      {
        label: "Academic Sessions",
        href: "#",
        icon: "calendar-check",
        active: false,
      },
    ],
  },
  {
    title: "System",
    items: [
      {
        label: "Reports",
        href: "#",
        icon: "file-bar-chart",
        active: false,
      },
      {
        label: "Notifications",
        href: "#",
        icon: "bell",
        active: false,
      },
    ],
  },
];

const sidebar = document.querySelector(".sidebar-nav");

ACADEMIC_MANAGEMENT_DATA.forEach((section) => {
  const navGroup = document.createElement("div");
  navGroup.className = "nav-group";

  const heading = document.createElement("div");
  heading.className = "nav-heading";
  heading.textContent = section.title.toUpperCase();

  const ul = document.createElement("ul");

  section.items.forEach((item) => {
    const li = document.createElement("li");
    li.className = "sidebar-description";

    const link = document.createElement("a");
    link.href = item.href;
    link.className = `nav-link${item.active ? " active" : ""}`;

    const dot = document.createElement("span");
    dot.className = "dot";
    dot.textContent = "•";

    link.appendChild(dot);
    link.append(" " + item.label);

    li.appendChild(link);
    ul.appendChild(li);
  });

  navGroup.appendChild(heading);
  navGroup.appendChild(ul);

  sidebar.appendChild(navGroup);
});
