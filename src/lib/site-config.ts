/**
 * Central place for everything that changes per edition of VIBO Kiplekker.
 * Update the order URL, event details and contact info here.
 */
export const ORDER_URL = "https://bestelling.vibo-kiplekker.be";

/** Shown wherever a detail is not known yet. */
export const TBD = "Nog te bepalen";

export const SITE = {
    name: "VIBO Kiplekker",
    website: "www.vibo-kiplekker.be",
    purpose: "ten voordele van de bosklassen OV1",
    tagline: "Een heerlijke maaltijd voor een prachtig doel!",
    description:
        "Schuif gezellig mee aan tafel bij ons op school of geniet thuis van je afhaalmaaltijd. Met elke bestelling draag je bij aan onvergetelijke bosklassen voor onze OV1-leerlingen!",
};

export const EVENT_INFO = {
    datum: "Zondag 28 februari 2027",
    locatie: "Vibo De Brem - Oude Arendonkse Baan 36, Oud-Turnhout",
    bestellenTot: "Zondag 21 februari 2027",
    afhaalmoment: "Zondag 28 februari 2027 tussen 10u00 en 12u00",
    shiften: ["11u - 12u45", "13u15 - 15u"],
};

/** Contact placeholders — replace once known. */
export const CONTACT = {
    email: "info@vibo-kiplekker.be",
};

export const NAV_LINKS = [
    { label: "Home", href: "#top" },
    { label: "Over het evenement", href: "#over" },
    { label: "Menu", href: "#menu" },
    { label: "Praktische info", href: "#info" },
] as const;
