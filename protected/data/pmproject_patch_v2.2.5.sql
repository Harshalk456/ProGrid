-- change the existing database adding new entries in usecases
-- update the database on version 2.2.4 to version 2.2.5
-- remark:
-- Extended towards new usecases that model cyber security (level C)

INSERT INTO `usecases` (`usecases_id`, `name`, `description`, `department`, `tags`, `related_program`, `digi_stage`, `production_cost`, `time`, `quality`, `flexibility`, `sustainability`, `scope`) VALUES
(132,"OT Risk & Mission Impact Assessment","An assessment to provide a clear understanding of the risks and impact for the OT Factory Shopfloor.",'["Global","Local"]','["OT Security foundation"]','OT Security', 'C',0,0,0,0,0,''),
(133,"Infrastructure Management","The management of both technical and operational components for business effectiveness.",'["Global","Local"]','["OT Security foundation"]','OT Security', 'C',0,0,0,0,0,''),
(134,"Asset Management","Central source of information on the complete lifecycle of the GEA OT Factory Shopfloor organization assets.",'["Global","Local"]','["OT Security foundation"]','OT Security', 'C',0,0,0,0,0,''),
(135,"Security governance & training","An organizational model, structure, leadership, and training guidance to develop a comprehensive and coordinated approach to cybersecurity.",'["Global","Local"]','["OT Security foundation"]','OT Security', 'C',0,0,0,0,0,''),
(136,"Network segmentation, zoning & firewall","An architectural approach with the purpose of improving network performance and security.",'["Global","Local"]','["OT Security foundation"]','OT Security', 'C',0,0,0,0,0,''),
(137,"IEC compliance assessments","Assessment based on compliance standard to demonstrate the security and compliance of the systems and components.",'["Global","Local"]','["OT Security foundation"]','OT Security', 'C',0,0,0,0,0,''),
(138,"OT remote access","Secure remote access solution for the OT Factory Shopfloor to enable remote access securely while minimizing risk.",'["Global","Local"]','["OT Security foundation"]','OT Security', 'C',0,0,0,0,0,''),
(139,"OT back-up","Technical solution that develops copies of (critical) data that can be recovered in the event of a primary data failure.",'["Global"]','["Enhance OT security operations"]','OT Security', 'C',0,0,0,0,0,''),
(140,"Cyber hygiene dashboard","A tool that supports the GEA OT Factory Shopfloor to reduce their exposure to threats by taking a proactive approach to mitigating attack vectors",'["Global"]','["Enhance OT security operations"]','OT Security', 'C',0,0,0,0,0,''),
(141,"Log aggregation","A complete and secure mechanism that centralizes the capturing, normalization and consolidation of logs of the OT Factory Shopfloor for correlation and analyses of the data.",'["Global","Local"]','["Enhance OT security operations"]','OT Security', 'C',0,0,0,0,0,''),
(142,"Security Use Case development","A clear methodology on how to implement controls, and/or incident detection and to determine how a company may respond to specific behavior. ",'["Global"]','["Enhance OT security operations"]','OT Security', 'C',0,0,0,0,0,''),
(143,"NSM, anomalous behavior detection & alerting","Technical solution that supports in detecting unexpected, unwanted and rare events in the GEA OT Factory Shopfloor environments and alerts on it.",'["Global"]','["Enhance OT security operations"]','OT Security', 'C',0,0,0,0,0,''),
(144,"Endpoint security","The practice of securing OT endpoints within their limits.",'["Global","Local"]','["Enhance OT security operations"]','OT Security', 'C',0,0,0,0,0,''),
(145,"Optimized Infrastructure Management","An optimized infrastructure management platform that enables to administer and manage the technology lifecycle of infrastructure components in the OT Factory Shopfloor.",'["Global"]','["Enhance OT security operations"]','OT Security', 'C',0,0,0,0,0,''),
(146,"OT SOC & Playbook Development","Centralized function where continuously monitoring and improving of an organization's security posture takes place.",'["Global"]','["Mature OT Security Cyber Resilience"]','OT Security', 'C',0,0,0,0,0,''),
(147,"Incident response","A well-organized approach to combat, manage and contain (cyber)incidents.",'["Global"]','["Mature OT Security Cyber Resilience"]','OT Security', 'C',0,0,0,0,0,''),
(148,"Integrated tooling","A system that allows for agile and seamless collaboration.",'["Global"]','["Mature OT Security Cyber Resilience"]','OT Security', 'C',0,0,0,0,0,''),
(149,"Threat Intel & Forensics","Technology that leverages threat intelligence information into actionable opportunities.",'["Global"]','["Mature OT Security Cyber Resilience"]','OT Security', 'C',0,0,0,0,0,''),
(150,"IT/OT Unified Vision/Approach including IAM","An infrastructure of IT systems, OT systems and IAM that enable secure (remote) working, improve operational effectiveness and reduce costs.",'["Global"]','["Mature OT Security Cyber Resilience"]','OT Security', 'C',0,0,0,0,0,''),
(151,"Stable Operations","Methodology to achieve constant conditions and unified operations that improves the overall performance, stability and value of production.",'["Global"]','["Mature OT Security Cyber Resilience"]','OT Security', 'C',0,0,0,0,0,''),
(152,"Supplier security risk","A process that provides visibility into the processes, policies and interdependence of the supply chain.",'["Global"]','["Continuously improve"]','OT Security', 'C',0,0,0,0,0,''),
(153,"Threat hunting","A proactive structured human approach to identifying previously unknown, or ongoing non-remediated threats.",'["Global"]','["Continuously improve"]','OT Security', 'C',0,0,0,0,0,''),
(154,"Playbook automation / orchestration opportunities","A process that supports solving routine procedures with an efficient and coherent response and eliminates repetitive tasks.",'["Global"]','["Continuously improve"]','OT Security', 'C',0,0,0,0,0,''),
(155,"Adversarial simulation & blue team","A realistic rehearsal for the company’s security controls function and blue team.",'["Global"]','["Continuously improve"]','OT Security', 'C',0,0,0,0,0,''),
(156,"Attack path prediction","Methodology and tooling that simulates different attack paths through a system/environment and prioritize critical and potential risk.",'["Global"]','["Continuously improve"]','OT Security', 'C',0,0,0,0,0,'');

-- set all data that is the same for all columny
UPDATE `usecases`
    SET `data_url`="", 
        `business_value`="", 
        `scope`='["CTO","ETO","Projects","LC","HC","Security"]', 
        `related_program`="OT Security",
        `total_potential`=0
    WHERE `usecases_id`<=156 AND `usecases_id`>=132;

-- Source Code for EXCEL MACRO Generation to form the insert statement above
-- ="(" 
--     & A2 
--     & ",""" 
--     & B2 
--     & """,""" 
--     & C2 
--     & """,'" 
--     & WENN(UND(E2="x";F2="x");"[""Global"",""Local""]";
--         WENN(E2="x";"[""Global""]";
--         WENN(F2="x";"[""Local""]";
--         "[]")))
--     & "','[""" 
--     & D2 
--     & """]'," 
--     & "'OT Security', 'C',0,0,0,0,0,''),"

-- Format as of 2.2.23:
-- A    B               C           D       E               F               G
-- ID	Usecase name	Description	Tags	Global          Local   	    Dependency (requires use case) to work properly


