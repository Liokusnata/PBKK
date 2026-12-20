const seedReports=[
{id:1,title:"Laporan Bulky Items",description:"Data contoh telah dianonimkan.",address:"Lokasi sintetis 1, Kecamatan Contoh",issue_type:"Bulky Items",status:"Closed",priority:"High"},
{id:2,title:"Laporan Illegal Dumping",description:"Data contoh telah dianonimkan.",address:"Lokasi sintetis 2, Kecamatan Contoh",issue_type:"Illegal Dumping",status:"In Process",priority:"Medium"},
{id:3,title:"Laporan Active Camp",description:"Data contoh telah dianonimkan.",address:"Lokasi sintetis 3, Kecamatan Contoh",issue_type:"Active Camp",status:"Referred",priority:"High"},
{id:4,title:"Laporan Litter",description:"Data contoh telah dianonimkan.",address:"Lokasi sintetis 4, Kecamatan Contoh",issue_type:"Litter",status:"New",priority:"Medium"},
{id:5,title:"Laporan Other",description:"Data contoh telah dianonimkan.",address:"Lokasi sintetis 5, Kecamatan Contoh",issue_type:"Other",status:"Closed",priority:"Low"}];
const storageKey="ecoreport-demo-reports";
let reports=JSON.parse(localStorage.getItem(storageKey)||"null")||seedReports;
function saveReports(){localStorage.setItem(storageKey,JSON.stringify(reports))}
function showView(name){document.querySelectorAll(".view").forEach(v=>v.classList.add("hidden"));document.getElementById(name+"-view").classList.remove("hidden");if(name==="dashboard")renderDashboard();if(name==="reports")renderReports()}
document.querySelectorAll("[data-view]").forEach(el=>el.addEventListener("click",e=>{e.preventDefault();showView(el.dataset.view)}));
function escapeHtml(value){const el=document.createElement("span");el.textContent=value;return el.innerHTML}
function renderDashboard(){
document.getElementById("total-count").textContent=reports.length;
document.getElementById("new-count").textContent=reports.filter(r=>r.status==="New").length;
document.getElementById("process-count").textContent=reports.filter(r=>r.status==="In Process").length;
document.getElementById("closed-count").textContent=reports.filter(r=>r.status==="Closed").length;
document.getElementById("latest-list").innerHTML=reports.slice(-5).reverse().map(r=>`<p><strong>#${r.id}</strong> ${escapeHtml(r.title)}<br><span class="muted">${escapeHtml(r.address)}</span></p>`).join("");
const totals={};reports.forEach(r=>totals[r.issue_type]=(totals[r.issue_type]||0)+1);
document.getElementById("issue-list").innerHTML=Object.entries(totals).sort((a,b)=>b[1]-a[1]).map(([issue,total])=>`<p>${escapeHtml(issue)}<strong style="float:right">${total}</strong></p>`).join("");
}
function renderReports(){
const search=document.getElementById("search-input").value.toLowerCase(),status=document.getElementById("status-filter").value;
const filtered=reports.filter(r=>(!search||[r.title,r.address,r.issue_type].join(" ").toLowerCase().includes(search))&&(!status||r.status===status));
document.getElementById("report-table").innerHTML=filtered.length?filtered.map(r=>`<tr><td>#${r.id}</td><td><strong>${escapeHtml(r.title)}</strong><br><span class="muted">${escapeHtml(r.issue_type)}</span></td><td>${escapeHtml(r.address)}</td><td><span class="badge ${r.status.toLowerCase().replaceAll(" ","-")}">${escapeHtml(r.status)}</span></td><td>${escapeHtml(r.priority)}</td></tr>`).join(""):`<tr><td colspan="5">Tidak ada laporan.</td></tr>`;
}
document.getElementById("search-input").addEventListener("input",renderReports);
document.getElementById("status-filter").addEventListener("change",renderReports);
document.getElementById("report-form").addEventListener("submit",event=>{
event.preventDefault();const form=new FormData(event.currentTarget),latitude=form.get("latitude"),longitude=form.get("longitude");
const report={id:reports.length?Math.max(...reports.map(r=>r.id))+1:1,title:form.get("title"),description:form.get("description"),address:form.get("address"),issue_type:form.get("issue_type"),priority:form.get("priority"),status:"New",latitude:latitude?Number(latitude):null,longitude:longitude?Number(longitude):null};
if((report.latitude!==null&&(report.latitude<-90||report.latitude>90))||(report.longitude!==null&&(report.longitude<-180||report.longitude>180))){alert("Lintang atau bujur berada di luar batas.");return}
reports.push(report);saveReports();event.currentTarget.reset();showView("reports");
});renderDashboard();
