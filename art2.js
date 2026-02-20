const artists = [
    {
        name: "إسماعيل شموط",
        image: "https://upload.wikimedia.org/wikipedia/commons/8/83/Ismail_Shamout_Palestinian_artist.jpg",
        bio: "رائد من رواد الفن التشكيلي الفلسطيني، عبّر في أعماله عن النكبة والهوية الوطنية."
    },
    {
        name: "تمام الأكحل",
        image: "https://upload.wikimedia.org/wikipedia/commons/5/57/Tamem_Al-Akhal.jpg",
        bio: "رسامة فلسطينية استخدمت الفن لتوثيق المعاناة والنضال الفلسطيني، وزوجة الفنان إسماعيل شموط."
    },
    {
        name: "نزيه خاطر",
        image: "https://upload.wikimedia.org/wikipedia/commons/thumb/d/db/Nazih_Khater.jpg/640px-Nazih_Khater.jpg",
        bio: "فنان فلسطيني قدم أعمالًا فنية مستوحاة من التراث والمقاومة."
    },
    {
        name: "كمال بلاطة",
        image: "https://upload.wikimedia.org/wikipedia/commons/thumb/c/ce/Kamal_Boullata.jpg/640px-Kamal_Boullata.jpg",
        bio: "فنان وباحث فلسطيني مزج بين الخط العربي والفن التجريدي في لوحاته."
    },
    {
        name: "سليمان منصور",
        image: "https://upload.wikimedia.org/wikipedia/commons/thumb/d/df/Suleiman_Mansour.jpg/640px-Suleiman_Mansour.jpg",
        bio: "أشهر أعماله \"جمل المحامل\" التي أصبحت رمزًا للهوية الفلسطينية."
    },
    {
        name: "نور بكر",
        image: "https://static01.nyt.com/images/2023/10/17/multimedia/17palestinian-artists-nour-bakr-01-jvqt/17palestinian-artists-nour-bakr-01-jvqt-articleLarge.jpg",
        bio: "فنانة معاصرة تمزج الفن الرقمي والرسوم لتعبر عن واقع الشباب الفلسطيني."
    }
];

const grid = document.getElementById("artist-grid");

artists.forEach(artist => {
    const card = document.createElement("div");
    card.className = "card";
    card.innerHTML = `
    <img src="${artist.image}" alt="${artist.name}">
    <div class="card-body">
      <h2>${artist.name}</h2>
      <p>${artist.bio}</p>
    </div>
  `;
    grid.appendChild(card);
});
